<?php

namespace App\Http\Controllers\web;

use App\CustomerNotification;
use App\Customer;
use App\DeliveryTeam;
use GuzzleHttp\Client;
use App\Orders;
use App\Category;
use App\User;
use Carbon\Carbon;
use App\Locations;
use App\CustomerNotificationSender;
use App\Providers\FCMServiceProvider;
use App\Providers\NewFCMServiceProvider;
use App\Repositories\Customer\ICustomerRepository;
use function GuzzleHttp\Promise\all;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use LaravelFCM\Message\OptionsBuilder;
use LaravelFCM\Message\PayloadDataBuilder;
use LaravelFCM\Message\PayloadNotificationBuilder;
use FCM;
use mysql_xdevapi\Exception;


class NotificationController extends Controller
{
    //
    private $FCM;
    private $NewFCM;

    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
        $this->NewFCM = new NewFCMServiceProvider(env('FIREBASE_KEY'));
    }

    public function index()
    {
        $user = User::where('id',auth()->id())->where('current_country',auth()->user()->current_country)->first();

        $data = $user->Notifications;
        return view('Admin.Notifications.view', ['data' => $data]);

//        $data['locations'] = Locations::where('country_id',auth()->user()->current_country)->where('active', 1)->get();
//        $data['categories'] = Category::where('country_id',auth()->user()->current_country)->get();
//        return view('Admin.Notifications.manage', $data);
    }


    public function edit()
    {
       $locations = Locations::where('country_id',auth()->user()->current_country)->where('active', 1)->get();
        $array = [];
        if(is_array(json_decode(auth()->user()->locations))  && auth()->user()->role_id != 4 &&   auth()->user()->role_id != 5){
            foreach ($locations as $location){
                if (in_array($location->id,json_decode(auth()->user()->locations))) {
                    array_push($array,$location);
                }
            }
            ;
        } else{
            $array = $locations;
        }
        $data['locations'] =  $array;
        $data['categories'] = Category::where('country_id',auth()->user()->current_country)->get();
        return view('Admin.Notifications.manage', $data);
    }

    public function Send(Request $request)
    {


        $this->validate($request, [
            'message' => 'required',
            'device' => 'required',
        ], [
            'message.required' => 'يرجى ادخال نص التنبيه ',

        ]);
        $images = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $new_image = time() . "." . $request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files/notifications');
            $path = $image->move($destinationPath, $new_image);
            $images = $new_image;
        }

        $title = $request->title ? $request->title : $request->message;
        $body = $request->message;
        $type = 1; // 1 Internal , 2 // external
        $url = $request->type;
        if ($request->type == 4) {
            $type = 2;
            $url = $request->url;
        }

        $android_id = null;
        $ios_id = null;

        if ($request->device == 1) {
            $customer = Customer::where('lang', 1)->where('active', 1)->where('status', 1)
                ->where('type', 1)
                ->where('country_id',auth()->user()->current_country)
                ->where('device_token', '!=', null)
                ->OrderBy('id', 'desc')
                ->chunk(50);

            $android_id = Customer::where('lang', 1)->where('active', 1)->where('status', 1)
                ->where('type', 1)
                ->where('country_id',auth()->user()->current_country)
                ->where('device_token', '!=', null)
                ->OrderBy('id', 'desc')
                ->pluck('device_token')
                ->chunk(300)
                ->all();

        }elseif($request->device == 2) {
            $customer = Customer::where('lang', 1)->where('active', 1)->where('status', 1)
                ->where('type', 2)
                ->where('country_id',auth()->user()->current_country)
                ->where('device_token', '!=', null)
                ->OrderBy('id', 'desc')
                ->chunk(50);

            $ios_id = Customer::where('lang', 1)->where('active', 1)->where('status', 1)
                ->where('type', 2)
                ->where('country_id',auth()->user()->current_country)
                ->where('device_token', '!=', null)
                ->OrderBy('id', 'desc')
                ->pluck('device_token')
                ->chunk(300)
                ->all();
        }else{
            $customer = Customer::where('lang', 1)->where('active', 1)
                ->where('country_id',auth()->user()->current_country)
                ->where('status', 1)
                ->where('device_token', '!=', null)
                ->OrderBy('id', 'desc')
                ->chunk(50);

            $android_id = Customer::where('lang', 1)->where('active', 1)->where('status', 1)
                ->where('type', 1)
                ->where('country_id',auth()->user()->current_country)
                ->where('device_token', '!=', null)
                ->OrderBy('id', 'desc')
                ->pluck('device_token')
                ->chunk(300)
                ->all();

            $ios_id = Customer::where('lang', 1)->where('active', 1)->where('status', 1)
                ->where('type', 2)
                ->where('country_id',auth()->user()->current_country)
                ->where('device_token', '!=', null)
                ->OrderBy('id', 'desc')
                ->pluck('device_token')
                ->chunk(300)
                ->all();
        }

        $data = [
            'c' => $customer,
            'and' => $android_id,
            'ios' => $ios_id
        ];

        dd($data);



        $notify_data = [
            'title_ar' => $title,
            'title_tr' => $title,
            'body' => $body,
            'url' => $url,
            'type' => $type,
            'id' => 0,
            'image' => $images
        ];

        $notfication = [
            "MessageTitle" => $title,
            "MessageBody" => $body,
            "MessageLink" => !is_null($images) ? env('SYSTEM_URL') . '/files/notifications/' . $images : null,
            'MessageType' => $request->type,
            'MessageUrls' => $request->type == 4 ? $request->url : null,
        ];

        $paylode = [
            "data" => $notfication,
        ];


        $t = $notfication['MessageTitle'];
        $b = $notfication['MessageBody'];
        $type = $notfication['MessageType'];
        $img = $notfication['MessageLink'];
        $link = $notfication['MessageUrls'];

        $paylodeIOS = [
            'notification' => [
                'title' => $t,
                'body' => $b,
            ],
            'apns' => [
                'headers' => [
                    'apns-priority' => '10',
                ],
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => '',
                            'body' => $b,
                        ],
                        'badge' => 0,
                        "mutable-content" => 1,
                        "category" => "myNotificationCategory",
                    ],
                    'MessageType' => $type,
                    'MessageUrls' => $url,
                    'pic_url' => $img,
                ],
            ],
        ];


        $aa = [];
        if(!is_null($android_id)){
            foreach ($android_id as $an) {
                foreach ($an as $a) {
                    $aa[] = $a;
                }
                $d['a'] = $this->NewFCM->sendToDevices($aa, $paylode);
                $aa = [];
            }
        }


        $aa = [];
        if(!is_null($ios_id)) {
            foreach ($ios_id as $an) {
                foreach ($an as $a) {
                    $aa[] = $a;
                }
                $d['i'] = $this->NewFCM->sendToDevices($aa, $paylodeIOS);
                $aa = [];
            }
        }

        $cu = $customer->chunk(50);

        foreach ($cu as $cc) {
            foreach ($cc as $c) {
                try {
                    $array[] = [
                        'customer_id' => $c->id,
                        'data' => json_encode($notify_data),
                    ];

                } catch (\Exception $e) {

                }
            }
            CustomerNotification::insert($array);
            $array = [];
        }


        return redirect()->route('notification.edit')->with('success', 'تمت عملية الارسال بنجاح');


    }


    public function SendAjax(Request $request)
    {


        $images = null;
        $title = $request->title ? $request->title : $request->msg;
        $body = $request->msg;


        $category = $request->category == null ? 0 : $request->category;;
        $item_id = $request->item_id == null ? 0 : $request->item_id;


        $position = 0;
        if ($request->type == 6) {
            $categories = Category::where('active', 1)->whereNotIn('id', [1, 2])->orderBy('ordered', 'asc')->get();
            foreach ($categories as $key => $categoryItem) {
                if ($categoryItem->id == $request->category) {
                    $position = $key;
                }
            }
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $new_image = time() . "." . $request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files/notifications');
            $path = $image->move($destinationPath, $new_image);

            $images = $new_image;
        }


        $notfication = [
            "MessageTitle" => $title,
            "MessageBody" => $body,
            "MessageLink" => !is_null($images) ? url('image/' . $images) : null,
//            "MessageLink" => "https://www.shaw.ca/uploadedImages/Television/Shaw_Go/TSN/tablet-screen1.jpg",
            'MessageType' => $request->type,
            'MessageUrls' => $request->type == 4 ? $request->url : null,
            'MessageCategoryId' => $request->type == 6 ? $category : 0,
            'MessageItemId' => $request->type == 5 ? $item_id : 0,
            'Position' => $position,
        ];



        $paylodeIOS = array(
            'title' => $title,
            'text' => $body,
            "mutable-content" => 1,
            'sound' => 'default',
            'badge' => 0,
            'MessageType' => $request->type,
            'MessageUrls' => $request->type == 4 ? $request->url : '0',
            'MessageCategoryId' => $request->type == 6 ? $category : '0',
            'MessageItemId' => $request->type == 5 ? $item_id : '0',
            'pic_url' => !is_null($images) ? url('image/' . $images) : null,
            'Position' => $position,
            'large_icon' => 'https://cdn4.iconfinder.com/data/icons/iconsimple-logotypes/512/github-512.png',
            'apns' => [
                'headers' => [
                    'apns-priority' => '10',
                ],
                "mutable-content" => 1,
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => '',
                            'body' => $body,
                        ],
                        'badge' => 0,
                        "mutable-content" => 1,
                        "category" => "myNotificationCategory",
                    ],
                    'MessageType' => $request->type,
                    'MessageUrls' => $request->type == 4 ? $request->url : null,
                    'MessageCategoryId' => $request->type == 6 ? $category : 0,
                    'MessageItemId' => $request->type == 5 ? $item_id : 0,
                    'pic_url' => !is_null($images) ? url('image/' . $images) : null,
                    'Position' =>$position,
                ],
            ],

        );

        $id_customers = $request->ids;
        $id_customers = explode(',', $id_customers);
        $android_id = [];
        $ios_id = [];
        if($request->device == 3){
            if($request->uses == 3){
                $ios_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)->where('type', 2)->pluck('device_token')->toArray();
                $android_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)->where('type', 1)->pluck('device_token')->toArray();
            }else{
                $ios_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)
                    ->where('lang',$request->uses)
                    ->where('type', 2)->pluck('device_token')->toArray();

                $android_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)
                    ->where('lang',$request->uses)
                    ->where('type', 1)->pluck('device_token')->toArray();

            }
        }elseif($request->device == 2){
            if($request->uses == 3){
                $ios_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)
                    ->where('type', 2)->pluck('device_token')->toArray();

            }else{
                $ios_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)
                    ->where('lang',$request->uses)
                    ->where('type', 2)->pluck('device_token')->toArray();
            }
        }elseif($request->device == 1){
            if($request->uses == 3){
                $android_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)->where('type', 1)->pluck('device_token')->toArray();

            }else{
                $android_id = Customer::whereIn('id', $id_customers)
                    ->where('country_id',auth()->user()->current_country)
                    ->where('lang',$request->uses)
                    ->where('type', 1)->pluck('device_token')->toArray();

            }
        }

//        $android_id = Customer::whereIn('id', $id_customers)->where('type', 1)->pluck('device_token')->toArray();
//        dd($ios_id);

        $notfication2 = [
            "title_ar" => $title,
            "title_tr" => $title,
            "body" => $body,
            "image" => url('image/' . $images) ,
            'type' => $request->type,
            'url' => $request->type == 4 ? $request->url : null,
            'category_id' =>$request->type == 6 ? $category : 0,
            'item_id' => $request->type == 5 ? $item_id : 0,
            'position' => $position,

        ];
        $ids =[];
        try {
            //dd($android_id);
            if (!empty($android_id)){
                $this->sendTestNotify($notfication, $android_id, 1);

            }

            if (!empty($ios_id)){
                $this->sendTestNotify($paylodeIOS, $ios_id, 2);

            }

            for ($x = 0; $x < count($android_id); $x++) {
                    $array[] = [
                        'customer_id' => $id_customers[$x],
                        'data' => json_encode($notfication2),
                    ];
            }

            for ($x = 0; $x < count($ios_id); $x++) {
                    $array[] = [
                        'customer_id' => $id_customers[$x],
                        'data' => json_encode($notfication2),
                    ];
            }
            CustomerNotification::insert($array);

        } catch (\Exception $e) {
            return $e->getMessage();
        }


        return response()->json('1', 200);

    }


    public function SendAjaxOrderStatus($id,$status)
    {
        $data = Orders::find($id);
        $images = null;
        $cc = Customer::find($data->customer_id);

        if($cc->lang == 1){
            $ts1 = "تحضير  طلبية";
            $bs1 = "جاري تحضير الطلبية رقم";
            $ts2 = "توصيل  طلبية";
            $bs2 = "جاري توصيل الطلبية رقم";
            $ts3 = "توصيل  طلبية";
            $bs3 = "تم توصيل الطلبية رقم";
        }elseif($cc->lang == 2){
            $ts1 = "Sipariş hazırlayın";
            $bs1 = "Sipariş hazırlanıyor numara";

            $ts2 = "Bir siparişin teslimi";
            $bs2 = "Sipariş teslim ediliyor numara";

            $ts3 = "Bir siparişin teslimi";
            $bs3 = "Sipariş teslim edildi numara";
        }else{
            $ts1 = "Prepare an order";
            $bs1 = "Preparing order number";

            $ts2 = "Delivery of an order";
            $bs2 = "The order is being delivered number";

            $ts3 = "Delivery of an order";
            $bs3 = "Order delivered number";
        }

        $images = null;
        if($status == 1){
            $title = $ts1;
            $body = $bs1." ".$data->id;
        }elseif($status == 2){
            $title = $ts2;
            $body = $bs2." ".$data->id;
        }else{
            $title = $ts3;
            $body = $bs3." ".$data->id;
        }


        /*if($status == 1){
            $title = "  تحضير  طلبية   " ;
            $body = "جاري تحضير الطلبية رقم ".$data->id;
        }elseif($status == 2){
            $title = "  توصيل  طلبية   " ;
            $body = "جاري توصيل الطلبية رقم ".$data->id;
        }else{
            $title = "  توصيل  طلبية   " ;
            $body = "تم توصيل الطلبية رقم ".$data->id;
        }*/

        $notfication = [
            "MessageTitle" => $title,
            "MessageBody" => $body,
            "MessageLink" =>  null,
//            "MessageLink" => "https://www.shaw.ca/uploadedImages/Television/Shaw_Go/TSN/tablet-screen1.jpg",
            'MessageType' => 7,
            'MessageUrls' => null,
            'MessageCategoryId' => 0,
            'MessageItemId' => 0,
            'Position' => 0,
        ];

        $paylodeIOS = array(
            'title' => $title,
            'text' => $body,
            "mutable-content" => 1,
            'sound' => 'default',
            'badge' => 0,
            'MessageType' => 7,
            'MessageUrls' =>  '0',
            'MessageCategoryId' =>  '0',
            'MessageItemId' =>  '0',
            'pic_url' =>  null,
            'Position' => 0,
            'large_icon' => 'https://cdn4.iconfinder.com/data/icons/iconsimple-logotypes/512/github-512.png',
            'apns' => [
                'headers' => [
                    'apns-priority' => '10',
                ],
                "mutable-content" => 1,
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => '',
                            'body' => $body,
                        ],
                        'badge' => 0,
                        "mutable-content" => 1,
                        "category" => "myNotificationCategory",
                    ],
                    'MessageType' => 7,
                    'MessageUrls' =>  null,
                    'MessageCategoryId' =>  0,
                    'MessageItemId' => 0,
                    'pic_url' => null,
                    'Position' =>0,
                ],
            ],

        );

        $id_customers = $data->customer_id;
        $id_customers = explode(',', $id_customers);

        $ios_id = Customer::whereIn('id', $id_customers)->where('type', 2)->pluck('device_token')->toArray();
        $android_id = Customer::whereIn('id', $id_customers)->where('type', 1)->pluck('device_token')->toArray();
//        dd($ios_id);

        $notfication2 = [
            "title_ar" => $title,
            "title_tr" => $title,
            "body" => $body,
            "image" => url('image/' . $images) ,
            'type' => 7,
            'url' => null,
            'category_id' => 0,
            'item_id' => 0,
            'position' => 0,

        ];
        $ids =[];
        try {
            if (!empty($android_id)){
                $this->sendTestNotify($notfication, $android_id, 1);

            }

            if (!empty($ios_id)){
                $this->sendTestNotify($paylodeIOS, $ios_id, 2);

            }

            for ($x = 0; $x < count($id_customers); $x++) {
                $array[] = [
                    'customer_id' => $id_customers[$x],
                    'data' => json_encode($notfication2),
                ];
            }
            CustomerNotification::insert($array);

        } catch (\Exception $e) {
            return $e->getMessage();
        }


        return response()->json('1', 200);

    }

    public function SendAjaxOrderStatusDelevery($id,$order_id,$status)
    {
        //$data = Orders::find($id);
        $images = null;
        $cc = DeliveryTeam::find($id);

        if($cc->lang == 0){
            $ts1 = "تحضير  طلبية";
            $bs1 = "يرجى تحضير الطلبية رقم";
            $ts2 = "توصيل  طلبية";
            $bs2 = "يرجى توصيل الطلبية رقم";

        }elseif($cc->lang == 1){
            $ts1 = "Sipariş hazırlayın";
            $bs1 = "Sipariş hazırlanıyor numara";

            $ts2 = "Bir siparişin teslimi";
            $bs2 = "Sipariş teslim ediliyor numara";

        }else{
            $ts1 = "Prepare an order";
            $bs1 = "Preparing order number";

            $ts2 = "Delivery of an order";
            $bs2 = "The order is being delivered number";
        }

        $images = null;
        if($status == 1){
            $title = $ts1;
            $body = $bs1." ".$order_id;
        }else{
            $title = $ts2;
            $body = $bs2." ".$order_id;
        }


        $notfication = [
            "MessageTitle" => $title,
            "MessageBody" => $body,
            "MessageLink" =>  null,
//            "MessageLink" => "https://www.shaw.ca/uploadedImages/Television/Shaw_Go/TSN/tablet-screen1.jpg",
            'MessageType' => 7,
            'MessageUrls' => null,
            'MessageCategoryId' => 0,
            'MessageItemId' => 0,
            'Position' => 0,
        ];

        $paylodeIOS = array(
            'title' => $title,
            'text' => $body,
            "mutable-content" => 1,
            'sound' => 'default',
            'badge' => 0,
            'MessageType' => 7,
            'MessageUrls' =>  '0',
            'MessageCategoryId' =>  '0',
            'MessageItemId' =>  '0',
            'pic_url' =>  null,
            'Position' => 0,
            'large_icon' => 'https://cdn4.iconfinder.com/data/icons/iconsimple-logotypes/512/github-512.png',
            'apns' => [
                'headers' => [
                    'apns-priority' => '10',
                ],
                "mutable-content" => 1,
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => '',
                            'body' => $body,
                        ],
                        'badge' => 0,
                        "mutable-content" => 1,
                        "category" => "myNotificationCategory",
                    ],
                    'MessageType' => 7,
                    'MessageUrls' =>  null,
                    'MessageCategoryId' =>  0,
                    'MessageItemId' => 0,
                    'pic_url' => null,
                    'Position' =>0,
                ],
            ],

        );

        $id_customers = $id;
        $id_customers = explode(',', $id_customers);

        $ios_id = DeliveryTeam::whereIn('id', $id_customers)->where('type', 2)->pluck('device_token')->toArray();
        $android_id = DeliveryTeam::whereIn('id', $id_customers)->where('type', 1)->pluck('device_token')->toArray();
//        dd($ios_id);

        $notfication2 = [
            "title_ar" => $title,
            "title_tr" => $title,
            "body" => $body,
            "image" => url('image/' . $images) ,
            'type' => 7,
            'url' => null,
            'category_id' => 0,
            'item_id' => 0,
            'position' => 0,

        ];
        $ids =[];
        try {
            if (!empty($android_id)){
                $this->sendTestNotify($notfication, $android_id, 1);

            }

            if (!empty($ios_id)){
                $this->sendTestNotify($paylodeIOS, $ios_id, 2);

            }

            for ($x = 0; $x < count($id_customers); $x++) {
                $array[] = [
                    'customer_id' => $id_customers[$x],
                    'data' => json_encode($notfication2),
                ];
            }
            //CustomerNotification::insert($array);

        } catch (\Exception $e) {
            return $e->getMessage();
        }


        return response()->json('1', 200);

    }



    public function storUserNotify(Request $request)
    {
        dd($request->all());
        $this->validate($request, [
            'title' => 'required',
            'message' => 'required',
        ], [
            'message.required' => 'يرجى ادخال نص التنبيه ',

        ]);

        $category = $request->category_id != null ? $request->category_id : 0;
        $item_id = $request->item_id != null ? $request->item_id : 0;
        $position = 0;
        if ($request->type == 6) {
            $categories = Category::where('active', 1)->whereNotIn('id', [1, 2])->orderBy('ordered', 'asc')->get();
            foreach ($categories as $key => $categoryItem) {
                if ($categoryItem->id == $request->category_id) {
                    $position = $key;
                }
            }
        }


        $images = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $new_image = time() . "." . $request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files/notifications');
            $path = $image->move($destinationPath, $new_image);
            $images = $new_image;
        }


        $title = $request->title;
        $body = $request->message;

        $notfication = [
            "MessageTitle" => $title,
            "MessageBody" => $body,
            "MessageLink" => !is_null($images) ? url('image/' . $images) : null,
            'MessageType' => $request->type,
            'MessageUrls' => $request->type == 4 ? $request->url : null,
            'MessageCategoryId' => $request->type == 6 ? $category : 0,
            'MessageItemId' => $request->type == 5 ? $item_id : 0,
            'Position' => $position,

        ];

        $paylodeIOS = [
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'apns' => [
                'headers' => [
                    'apns-priority' => '10',
                ],
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => '',
                            'body' => $body,
                        ],
                        'badge' => 0,
                        "mutable-content" => 1,
                        "category" => "myNotificationCategory",
                    ],
                    'MessageType' => $request->type,
                    'MessageUrls' => $request->type == 4 ? $request->url : null,
                    'MessageCategoryId' => $request->type == 6 ? $category : 0,
                    'MessageItemId' => $request->type == 5 ? $item_id : 0,
                    'pic_url' => !is_null($images) ? url('image/' . $images) : null,
                    'Position' => $position,
                ],
            ],
        ];

        $customer = Customer::where('device_token', '!=', null)
            ->where('country_id',auth()->user()->current_country)
            ->groupBy('device_token')
            ->OrderBy('id', 'desc');

        if ($request->device == 1) {
            $customer = $customer->where('type', 1);
            $count = $customer->pluck('device_token')->count();
            $offset = ceil($count / 20);
            $this->proccessNotification($offset,$customer,$request,$notfication,$title,$body,$images,$category,$item_id,$position);
        } elseif ($request->device == 2) {
            $customer = $customer->where('type', 2);
            $count = $customer->pluck('device_token')->count();
            $offset = ceil($count / 20);
            $this->proccessNotification($offset,$customer,$request,$paylodeIOS,$title,$body,$images,$category,$item_id,$position);

        } else {

            $customerAnd = $customer->where('type', 1);
            $countAnd = $customerAnd->pluck('device_token')->count();
            $offsetAnd = ceil($countAnd / 20);
            //dd($customerAnd->pluck('device_token'));
            $this->proccessNotification($offsetAnd,$customerAnd,$request,$notfication,$title,$body,$images,$category,$item_id,$position);

            $customerIos = $customer->where('type', 2);
            $countIos = $customerIos->pluck('device_token')->count();
            $offsetIos = ceil($countIos / 20);

            $this->proccessNotification($offsetIos,$customerIos,$request,$paylodeIOS,$title,$body,$images,$category,$item_id,$position);

        }

//        $this->sendNotifyToUser();

        return redirect()->route('notification.edit')->with('success', 'تمت عملية الارسال بنجاح');

    }


    public function proccessNotification($offset,$customer,$request,$notfication,$title,$body,$images,$category,$item_id,$position){
        for ($x = 0; $x < $offset; $x++) {
            $ids = $customer->take(20)->skip($x * 20);
            $idsCustomer = $customer->take(20)->skip($x * 20);
            if ($request->region != 0) {
                $ids = $ids->get()->where('region', $request->region);
                $idsCustomer = $ids;
            }
            $ids = $ids->pluck('device_token')->toArray();
            $idsCustomer = $idsCustomer->pluck('id')->toArray();

            CustomerNotificationSender::create([
                "device_token" => json_encode($ids),
                "data" => json_encode($notfication),
                'title' => $title,
                'body' => $body,
                'link' => !is_null($images) ? url('image/' . $images) : null,
                'type' => $request->type,
                'url' => $request->type == 4 ? $request->url : null,
                'category_id' => $request->type == 6 ? $category : 0,
                'item_id' => $request->type == 5 ? $item_id : 0,
                'device' => 1,
                'data_base' => 1,
                'position' => $position,
                'ids' => json_encode($idsCustomer)
            ]);
        }
    }

    public function testData(Request $request)
    {


        $notfication = [
            "MessageTitle" => "test",
            "MessageBody" => "test",
            "MessageLink" => "https://foodrevolution.org/wp-content/uploads/2018/03/blog-featured_healthy_foods-20180306.jpg",
            'MessageType' => 2,
            'MessageUrls' => null,

        ];


        $customer = Customer::orderBy('id')->get();
        $count = $customer->pluck('device_token')->count();
        $offset = ceil($count / 250);
        for ($x = 0; $x < $offset; $x++) {
            $ids = $customer->pluck('device_token')->toArray();
            CustomerNotificationSender::create([
                "device_token" => json_encode($ids),
                "data" => json_encode($notfication)
            ]);
        }
        return $offset;
//    foreach ($data as $item){
//            $this->sendTestNotify(json_decode($item['data']), $item['device_token'] );
//    }
//    dd($customer['device_token']);
//    return $r;

    }

    public function sendNotifyToUser()
    {
        $data = CustomerNotificationSender::OrderBy('id', 'asc')->first();
        if ($data) {
            $type = $data['type'];
            $url = $data['url'];

            $notfication2 = [
                "title_ar" => $data['title'],
                "title_tr" => $data['title'],
                "body" => $data['body'],
                "image" => $data['link'],
                'type' => $data['type'],
                'url' => $data['url'],
                'category_id' => $data['category_id'],
                'item_id' => $data['item_id'],
                'position' => $data['position'],
            ];

            if ($data['device'] == 1) {
                $notfication = [
                    "MessageTitle" => $data['title'],
                    "MessageBody" => $data['body'],
                    "MessageLink" => $data['link'],
                    'MessageType' => $type,
                    'MessageUrls' => $url,
                    'MessageCategoryId' => $data['category_id'],
                    'MessageItemId' => $data['item_id'],
                    'Position' => $data['position'],

                ];
            } else {
                $notfication = [
                    'title' => $data['title'],
                    'body' => $data['body'],
                    'apns' => [
                        'headers' => [
                            'apns-priority' => '10',
                        ],
                        'payload' => [
                            'aps' => [
                                'alert' => [
                                    'title' => $data['title'],
                                    'body' => $data['body'],
                                ],
                                'badge' => 0,
                                "mutable-content" => 1,
                                "category" => "myNotificationCategory",
                            ],
                            'MessageType' => (int)$type,
                            'MessageUrls' => $url,
                            'MessageCategoryId' => $data['category_id'],
                            'MessageItemId' => $data['item_id'],
                            'pic_url' => $data['link'],
                            'Position' => $data['position'],
                        ],
                    ],
                ];
//                $notfication2 = $notfication;
            }
            if ($data->data_base == 1) {
                $ids = json_decode($data->ids);
                if ($ids) {
                    if (count($ids) != 0) {
                        for ($x = 0; $x < count($ids); $x++) {
                            try {
                                $array[] = [
                                    'customer_id' => $ids[$x],
                                    'data' => json_encode($notfication2),
                                ];

                            } catch (\Exception $e) {

                            }


                        }

                        CustomerNotification::insert($array);
                        $array = [];
                    }
                }
            }


            $this->sendTestNotify($notfication, json_decode($data->device_token), $data['device']);
            $data->delete();
        } else {

        }

    }

//    public function sendTestNotify($data, $token, $deviceType)
//    {
//        $registration_ids = is_array($token) ? $token : [$token];
//        if ($deviceType == 1) {
//            $fields = array(
//                'registration_ids' => $registration_ids,
////                'notification' => $data,
//                'data' => $data,
//
//            );
//        } else {
////            ['apns']['payload']
////            $fields = array(
////                'registration_ids' => $registration_ids,
////                'notification' => $data,
////                'data' => $data,
//////                "mutable-content" => 1,
////
////
////            );
//
//            $notification = $data;
//            $fields = array('registration_ids' => $registration_ids, 'notification' => $notification, 'priority' => 'high');
//
//
//        }
//
//
//        $fields = json_encode($fields);
//        $curl = curl_init();
//
//        curl_setopt_array($curl,
//            array(CURLOPT_URL => "https://fcm.googleapis.com/fcm/send",
//                CURLOPT_RETURNTRANSFER => true,
//                CURLOPT_ENCODING => "",
//                CURLOPT_MAXREDIRS => 10,
//                CURLOPT_TIMEOUT => 30,
//                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                CURLOPT_CUSTOMREQUEST => "POST",
//                CURLOPT_POSTFIELDS => $fields,
//                CURLOPT_HTTPHEADER =>
//                    array("authorization: key=AAAAC2NJ7q4:APA91bHi7exhnBK3wNlIay9XmRkjnHDPNY5XfJbvwLRRW3zwqp86JXHbaRoOOUd92NAfdaXcPSGXjRoI6E_yAsZW5HpH2pyVMFbXv5L4dMZNqEBVzXyehdzS3Ixnz1MHFfj5XhdvYJRR",
//                        "content-type: application/json"),));
//
//        $response = curl_exec($curl);
//
//        $err = curl_error($curl);
//        curl_close($curl);
////        dd($response);
//    }

    public function sendByLarvelFcm($dataGet, $token, $deviceType)
    {
//dd($dataGet);
        $optionBuilder = new OptionsBuilder();
        $optionBuilder->setTimeToLive(60 * 20);
        if ($deviceType == 1) {
            $notificationBuilder = new PayloadNotificationBuilder($dataGet['MessageTitle']);
            $notificationBuilder->setBody($dataGet['MessageBody'])
                ->setSound('default');
            $dataBuilder = new PayloadDataBuilder();
            $dataBuilder->addData($dataGet);
        } else {
            $notificationBuilder = new PayloadNotificationBuilder($dataGet['title']);
            $notificationBuilder->setBody($dataGet['body'])
                ->setSound('default');

            $dataBuilder = new PayloadDataBuilder();
            $dataBuilder->addData($dataGet);
        }


        $option = $optionBuilder->build();
        $notification = $notificationBuilder->build();
//        dd($notification);
        $data = $dataBuilder->build();
        $downstreWeSSaMesponse = FCM::sendTo($token, $option, $notification, $data);

    }

    public function ordersTimeNotification()
    {
        $client = new Client();
        $orders = Orders::with(['customer_data'])->whereDate('order_date', Carbon::today())->where('delivery_status', '==', 0)->get();
        $mytime = Carbon::now();
        $mytimeString = strtotime($mytime->toTimeString());

        $string = '';
        $check = 0;
        foreach ($orders as $order) {

            $finishTimeTime = Carbon::parse(json_decode($order->data)->time->time_to);
            $finishTime = strtotime(json_decode($order->data)->time->time_to);
            $totalDurationText = $finishTimeTime->diffForHumans($mytime);

            $totalDuration = $finishTime - $mytimeString;
            $minutes = floor($totalDuration / 60);

            if ($minutes < 30 && $minutes > 0) {
                $check = 1;
                $string .= 'الطلب رقم: ' . $order->id . "\n" . 'اسم الزبون: ' . $order->customer_data->first_name . ' ' . $order->customer_data->last_name . "\n" . 'الوقت المتبقي:' . $totalDurationText . "\n" . "--- --- ---" . "\n";

            } else {

            }
//        elseif ($minutes < 5 && $minutes >=0){
//            $check = 1;
//            $string .= 'الطلب رقم: ' . $order->id  . "\n" . 'الوقت المتبقي:' . $totalDurationText  . "\n" . "--- --- ---" . "\n" ;
//
//        }
//            $string .= 'الطلب رقم: ' . $order->id  . "\n" . 'الوقت المتبقي:' . $minutes  . "\n";

        }

        if ($check == 1) {
            try {
                $client->request('POST', 'https://api.telegram.org/bot949902331:AAExkwNPSPNw4VLG8moUpC5wzfobeIGBnx4/sendMessage', [
                    'form_params' => [
                        'text' => urldecode($string),
                        'chat_id' => '-360373068'
                    ]
                ]);
            } catch (\Exception $exception) {

            }
        }


    }
}
