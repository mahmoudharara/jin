<?php

namespace App\Http\Controllers\API;

use App\Customer;
use App\Contacts;
use App\Locations;
use App\AppsModel;
use App\Market;
use App\Country;
use App\CustomerAddresses;
use App\StoreItemTransactions;
use App\CustomerFavorite;
use App\CustomerNotification;
use App\CustomerPlaces;
use App\Places;

use App\Http\Requests\API\Customer\LoginRequest;
use App\Items;
use App\LocationData;
use App\Notifications\NewCustomer;
use App\Notifications\NewContacts;
use App\Notifications\NewOrders;
use App\Orders;
use App\Providers\FCMServiceProvider;
use App\Providers\SMSServiceProvider;
use App\Providers\PusherServiceProvider;
use App\Repositories\Category\ICategoryRepository;
use App\Sliders;
use App\Http\Resources\ItemCollection;
use App\User;
use Carbon\Carbon;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class CustomerController extends APIController
{
    //
    private $error_code = 400;
    private $FCM, $SMS, $Pusher;

    public function __construct()
    {
        date_default_timezone_set('Europe/Istanbul');

        $this->SMS = new SMSServiceProvider();
        $this->Pusher = new PusherServiceProvider();
        $this->middleware('APILanguage');
        $this->middleware('API', ['only' => [
            'contacts',
            'changeLanguage',
            'refreshDeviceToken',
            'favUnFav',
            'getFav',
            'locations',
            'addLocation',
            'NewaddLocation',
            'updateLocation',
            'NewupdateLocation',
            'deleteLocation',
            'getNotification',
            'getCustomerPlaces',
            'EditMobile',
            'ResendActivationCodeChange',
            'Activation_edit'
        ]]);

    }


    public function login(Request $request)
    {


        $langs = $request->header('Accept-Language');
        $request['lang'] = $this->getLanguageNumber($langs);
        $request['mobile'] = str_replace(' ', '', ltrim($request->mobile, '0') );
        $request['access_token'] = bin2hex(openssl_random_pseudo_bytes(64));
         if ($request['mobile'] != "8888888888" and $request['mobile'] != "515557745"){
            $request['verify_code'] = rand(pow(10, 4 - 1), pow(10, 4) - 1);
        }else{
             $request['verify_code'] = "0000";
         }
        $appCode = $request->header('App-Code');
        try {

            $rules = [
                'country_id' => 'required',
                'first_name' => 'required',
                'last_name' => 'required',
                'mobile' => 'required',
                'device_token' => 'required',
            ];

            $messsages = [
                'mobile.required' => trans('api_errors.mobile_required'),
                'device_token.required' => trans('api_errors.device_token_required'),
                'country_id.required' => trans('api_errors.country_id_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $customer = Customer::where('mobile', $request['mobile'])->where('country_id', $request->country_id)->first();
            if (!$customer) {

                $request['active'] = 1;
                $customer = Customer::create($request->all());

                CustomerAddresses::create([
                    'customer_id' => $customer->id
                    , 'name' => $this->getHomeAddressName($langs)
                    , 'icon' => 'home.png'
                    , 'status' => 1
                ]);
                CustomerAddresses::create([
                    'customer_id' => $customer->id
                    , 'name' => $this->getWorkAddressName($langs)
                    , 'icon' => 'work.png'
                    , 'status' => 1
                ]);


            } else {

                if ($customer->active == 0) {
                    $message = trans('api_errors.customer_block');
                    $error[] = [
                        'filed' => 'active',
                        'message' => $message
                    ];
                    return $this->generalResponse($this->error_code, $message, null, $error);
                }
                $customer->update($request->all());

            }



             $this->SMS->SendSMS($appCode,$customer->id, $customer->verify_code, 2);



        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->createResponse('Login Successfully', ['id' => $customer->id, 'country_id' => $customer->country_id, 'mobile' => $customer->mobile, 'verify_code' => $customer->verify_code]);

    }

    public function resendCode(Request $request)
    {
        $appCode = $request->header('App-Code');
        try {

            $rules = [
                'customer_id' => 'required',

            ];

            $messsages = [
                'customer_id.required' => trans('api_errors.customer_id'),

            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }


            $customer = Customer::where('id', $request['customer_id'])
                ->first(['id', 'country_id', 'mobile', 'access_token', 'first_name', 'last_name', 'status', 'active', 'lang', 'is_show']);

            $verify_code = rand(pow(10, 4 - 1), pow(10, 4) - 1);

            $customer->update(['verify_code' => $verify_code]);

//                        $smsMessage = trans('api_text.verifyMessage', ['verify_code' => $verify_code]);
            $this->SMS->SendSMS($appCode,$customer->id, $customer->verify_code, 2);

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }


        return $this->createResponse('Message Send Succes', []);


    }

    public function activation(Request $request)
    {
        try {

            $rules = [
                'verify_code' => 'required',
                'customer_id' => 'required|exists:customer,id'
            ];

            $messsages = [
                'verify_code.required' => trans('api_errors.verify_required'),
                'customer_id.required' => trans('api_errors.customer_id'),
                'customer_id.exists' => trans('api_errors.customer_exists'),
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }
            $customer = Customer::where('id', $request['customer_id'])
                ->first(['id', 'country_id', 'mobile', 'verify_code', 'access_token', 'first_name', 'last_name', 'active', 'lang', 'is_show']);
            if ($customer->verify_code != str_replace(' ', '', $request->verify_code)) {
                return $this->failedResponse('Error code activation');
            }

            try {
                $client = new Client();
                $client->request('POST', 'https://api.telegram.org/bot949902331:AAExkwNPSPNw4VLG8moUpC5wzfobeIGBnx4/sendMessage', [
                    'form_params' => [
                        'text' => urldecode("نوع العملية :تسجيل دخول جديد " . "\n" .
                            "اسم الزبون:" . $customer['first_name'] . " " . $customer['last_name'] . "\n" .
                            "رقم الجوال  :" . $customer->mobile . "\n"),
                        'chat_id' => '-325996807'
                    ]
                ]);

            } catch (\Exception $exception) {
            }
            try {
                $users = User::all();

                $arrayUser = [];
                foreach ($users as $user){
                    if ($user->role_id == 4 || $user->role_id == 5){
                        if(in_array($customer->country_id , json_decode($user->countries))){
                            array_push($arrayUser,$user);
                        }
                    }
                }

                $body_ar = 'مستخدم جديد ' . $customer->first_name . ' ' . $customer->last_name . ' بتاريخ ' . date('Y-m-d');
                $body_tr = 'Yeni bir sipariş no ' . $customer->id . ' verildi ' . date('Y-m-d');
                Notification::send($user, new NewCustomer(null, [
                    'title_ar' => $body_ar,
                    'title_tr' => $body_tr,
                    'id' => $customer->id,
                    'type' => 1
                ]));
                $notify_data = [
                    'title_ar' => $body_ar,
                    'title_tr' => $body_tr,
                    'id' => $customer->id,
                    'type' => 1
                ];

                $notify = new CustomerNotification();
                $notify->customer_id = $request->authData['id'];
                $notify->data = json_encode($notify_data);
                $notify->save();
                $this->Pusher->Push($notify);
                CustomerNotification::where('id', $notify->id)->delete();
            } catch (\Exception $exception) {
            }


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        $customer['mobile'] = $customer['country_code'] . ' ' . $customer['mobile'];
        return $this->createResponse('fetched Successfully', $customer);


    }

    public function changeLanguage(Request $request)
    {
        $langs = $request->header('Accept-Language');
        $langs = $this->getLanguageNumber($langs);
        $token = $request->header("Access-token");
        $customer = Customer::where('access_token', $token)->first();
        $customer->update(['lang' => $langs]);
        return $this->createResponse('updated sucsses', []);
    }

    public function refreshDeviceToken(Request $request)
    {
        try {

            $rules = [
                'device_token' => 'required'
            ];
            $messages = [
                'device_token.required' => trans('api_errors.device_token_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $customer = Customer::find($request->authData['id']);
            $customer->update(['device_token' => $request->device_token]);
        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
        return $this->createResponse('Refresh Successfully', []);
    }

    public function favUnFav(Request $request)
    {
        $token = $request->header('Access-token');  //check if there's token in the header
        $item_id = $request->item_id;

        $customer = Customer::where('access_token', $token)->first();
        $response = CustomerFavorite::where(
            ['customer_id' => $customer['id'], 'item_id' => $item_id]
        )->first();
        if ($response) {
            $response->delete();
            $message = " sucsses unfave";
            $status = false;
        } else {
            CustomerFavorite::create(
                ['customer_id' => $customer['id'], 'item_id' => $item_id]
            );
            $message = " sucsses fave";
            $status = true;
        }
        $data['status'] = $status;
        $data['item_id'] = $item_id;

        return response(['code' => 200, 'message' => $message, 'data' => $data], 200);
    }

    public function getFav(Request $request)
    {
        $token = $request->header('Access-token');
        $customerAddresses= [] ; //CustomerAddresses::where('id', $request->location_id)->with('location')->first();;
        $customer = Customer::where('access_token', $token)->first();
        $CustomerFavorite = CustomerFavorite::where('customer_id', $customer['id'])->pluck('item_id')->toArray();




        $items = Market::with('itemMarket')->whereHas('itemMarket', function ($query) use ($request ,$customerAddresses,$CustomerFavorite) {
            $query->where('active', 1)->whereIn('id', $CustomerFavorite);
        });
        if (isset($request->location_id) && $request->location_id != 0) {
            $location_id = CustomerAddresses::where('id', $request->location_id)->first()->location_id;
            //$location_id = $customerAddresses->location_id;
            $itemsId =   StoreItemTransactions::where('location_id',(int)$location_id )->pluck('item_id')->toArray();
            $items = $items->whereIn('item_id',$itemsId) ;
        }

        $request['customerAddresses'] = $customerAddresses;
        $data = new ItemCollection($items->get());

        return response(['code' => 200, 'message' => '', 'data' => $data], 200);
    }

    public function locations(Request $request)
    {

        try {
            $data = CustomerAddresses::where('customer_id', $request->authData['id'])
//                ->where('latitude', '!=', null)
//                ->where('longitude', '!=', null)
                ->get(['id', 'name', 'latitude', 'longitude', 'status','location_id','icon']);
            $ordersCustomer = Orders::where('customer_id', $request->authData['id'])->OrderBy('id', 'desc')->first();


            foreach ($data as $item) {
                $item->selected = 0;
                if ($ordersCustomer) {

                    if ($item->id == $ordersCustomer->location_id) {
                        $item->selected = 1;
                    }
                }

            }

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $data);
    }

    public function addLocation(Request $request)
    {

        try {
            //validation rules
            $rules = [
                'name' => 'required',
                'latitude' => 'required',
                'longitude' => 'required',
            ];

            $messsages = [
                'name.required' => trans('api_errors.name_required'), //'الرجاء ادخال رقم الجوال',
                'latitude.required' => trans('api_errors.latitude_required'),
                'longitude.required' => trans('api_errors.longitude_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $request['customer_id'] = $request->authData['id'];
            $request['icon'] = "other.png";
            $request['location_id'] = $this->GetArea($request->latitude, $request->longitude);
            $address = CustomerAddresses::create($request->all());

            if($request->places){

                try{
                    $places = json_decode($request->places);

                    foreach ($places as $place){
                        if(!empty($place->details)){
                            $insert[] = [
                                'customer_id' => $request->authData['id'],
                                'address_id' => $address->id,
                                'place_id' => $place->place_id,
                                'details' => $place->details,
                            ];
                        }

                    }
                    if(isset($insert)){
                        CustomerPlaces::insert($insert);
                    }
                }catch (\Exception $e){

                }
            }


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        //unset($obj->active);
        return $this->createResponse('Location Added Successfully', ['Location_data' => $address]);


    }



    public function updateLocation(Request $request)
    {

        try {
            //validation rules
            $rules = [
                'id' => 'required|exists:customer_addresses,id',
                'name' => 'required',
                'latitude' => 'required',
                'longitude' => 'required',
            ];

            $messsages = [
                'id.required' => trans('api_errors.id_required'), //'الرجاء ادخال رقم الجوال',
                'id.exists' => trans('api_errors.id_exists'), //'الرجاء ادخال رقم الجوال',
                'name.required' => trans('api_errors.name_required'), //'الرجاء ادخال رقم الجوال',
                'latitude.required' => trans('api_errors.latitude_required'),
                'longitude.required' => trans('api_errors.longitude_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);
            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $request['location_id'] = $this->GetArea($request->latitude, $request->longitude);
//            dd($request['location_id']);
            $address = CustomerAddresses::where('id', $request->id)->where('customer_id', $request->authData['id'])->first();
            if (!$address) {
                return $this->failedResponse('Error address');
            }

            $address->update($request->all());


            if($request->places){

                try{
                    $places = json_decode($request->places);
                    CustomerPlaces::where('address_id',$address->id)
                        ->where('customer_id',$request->authData['id'])
                        ->delete();
                    foreach ($places as $place){
                        if(!empty($place->details)){
                            $insert[] = [
                                'customer_id' => $request->authData['id'],
                                'address_id' => $address->id,
                                'place_id' => $place->place_id,
                                'details' => $place->details,
                            ];
                        }

                    }
                    if(isset($insert)){
                        CustomerPlaces::insert($insert);
                    }
                }catch (\Exception $e){

                }
            }

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }


        return $this->createResponse('Location Updated Successfully', ['Location_data' => $address]);


    }

    public function deleteLocation(Request $request)
    {
        try {

            $rules = [
                'id' => 'required|exists:customer_addresses,id',
            ];

            $messsages = [
                'id.required' => trans('api_errors.id_required'), //'الرجاء ادخال رقم الجوال',
                'id.exists' => trans('api_errors.id_exists'),
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }
            $addresss = CustomerAddresses::where('id', $request->id)->where('status', 0)->delete();
            if (!$addresss) {
                return $this->failedResponse('Error address');
            }


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
        return $this->createResponse('Delete Successfully', ['delete_data' => $addresss]);

    }

    public function getNotification(Request $request)
    {
        $language = $request->header('Accept-Language');
        $appCode = $request->header('App-Code');
        $country_id = $request->country_id;
        try {

            $country = Country::where('id', $country_id)->first();
            if ($country['p_lang'] == $language) {
                $name = 'title_ar';
            } else {
                $name = 'title_tr';
            }


            $data = CustomerNotification::where('customer_id', $request->authData['id'])->OrderBy('id', 'desc')->paginate(6);
            $dataPaging = $this->extractPagination($data, 'notification');
            $aa['notification'] = null;
            if ($dataPaging['notification']) {

                foreach ($dataPaging['notification'] as $item) {
                    $json = json_decode($item['data']);
                    $aa['notification'][] = array(
                        'id' => $item['id'],
                        'title' => $json->$name,
                        'date' => date('m/d', strtotime($item['created_at'])),
                        'status' => $item['read_at'] != null ? 1 : 0,
                        'url' => $json->url,
                        'type' => $json->type,
                        'category_id' => $json->category_id ?? 0,
                        'item_id' => $json->item_id ?? 0,
                        'position' => $json->position ?? 0,
                        'image' => $json->image,
                    );
                }

            }
            $aa['pagination'] = $dataPaging['pagination'];

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $aa);

    }


    public function getCustomerPlaces(Request $request){

        $address_id = $request->address_id;

        $data = CustomerPlaces::where('customer_id',$request->authData['id'])
            ->where('address_id',$address_id)
            ->get();

        return $this->successResponse('Fetched Successfully', $data);
    }







    public function EditMobile(Request $request)
    {
        $appCode = $request->header('App-Code');
        try {
            //validation rules
            $rules = [
                'new_mobile' => 'required',
                'country_id' => 'required',
            ];
            $messsages = [
                'new_mobile.required' => trans('api_errors.mobile_required'),
                'country_id.required' => trans('api_errors.country_id_required'),
            ];

            //validate request inputs
            $validator = Validator::make($request->all(), $rules,$messsages);
            //return response with status 422 that mean validation error

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $customer = Customer::where('id',$request->authData['id'])->where('country_id', $request->country_id)->first();
            if($customer){
                $obj = Customer::find($customer->id);
                $obj->new_mobile =   $request['mobile'] = str_replace(' ', '', ltrim($request->mobile, '0') );
                $obj->editable_code = rand(pow(10, 4 - 1), pow(10, 4) - 1);
                $obj->save();


                $this->SMS->SendSMS($appCode,$customer->id, $customer->editable_code, 0);

//                if ($obj->lang == 1) {
//                    $smsMessage = urlencode(" لإتمام تسجيلك يرجى إدخال الكود $obj->editable_code شكرا لاستخدام تطبيق بازار ");
//                    $this->SMS->SendSMS($obj->new_mobile, $smsMessage, 2);
//                } else {
//                    $smsMessage = urlencode("Kaydınızı tamamlamak için lütfen $obj->editable_code kodunu giriniz. Pazar uygulamasını kullandığınız için teşekkür ederiz.");
//                    $this->SMS->SendSMS($obj->new_mobile, $smsMessage, 0);
//                }

                return $this->createResponse('Contact Added Successfully', ['new_data' => ['id' => $obj->id, 'country_id' => $obj->country_id, 'mobile' => $obj->new_mobile, 'verify_code' => $obj->editable_code]]);

            }else{
                $message = trans('api_errors.customer_exists');
                $error[] = [
                    'filed' => 'mobile',
                    'message' => $message
                ];
                return $this->generalResponse($this->error_code, $message, null, $error);

            }

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }


    }

    public function Activation_edit(Request $request)
    {

        try {

            $rules = [
                'editable_code' => 'required',
            ];

            $messsages = [
                'editable_code.required' => trans('api_errors.verify_required'),
                'customer_id.required' => trans('api_errors.customer_id'),
                'customer_id.exists' => trans('api_errors.customer_exists'),
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }
            $customer = Customer::where('id', $request->authData['id'])
                ->first(['id', 'country_id', 'mobile', 'verify_code','editable_code', 'access_token', 'first_name', 'last_name', 'active', 'lang', 'is_show']);
            if ($customer->editable_code != str_replace(' ', '', $request->editable_code)) {
                return $this->failedResponse('Error code activation');
            }

            $obj = Customer::find($request->authData['id']);
            $obj->status = 1;
            $obj->mobile = $obj->new_mobile;
            $obj->new_mobile = $customer->mobile;
            $obj->editable_code = null;
            $obj->save();

            try {
                $client = new Client();
                $client->request('POST', 'https://api.telegram.org/bot949902331:AAExkwNPSPNw4VLG8moUpC5wzfobeIGBnx4/sendMessage', [
                    'form_params' => [
                        'text' => urldecode("نوع العملية :تعديل رقم الجوال " . "\n" .
                            "اسم الزبون:" . $customer['first_name'] . " " . $customer['last_name'] . "\n" .
                            "رقم الجوال الجديد  :" . $customer->new_mobile . "\n"),
                        'chat_id' => '-325996807'
                    ]
                ]);


            } catch (\Exception $exception) {
            }

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        $customer['mobile'] = $customer['country_code'] . ' ' . $obj->mobile;
        return $this->createResponse('fetched Successfully', $customer);

    }

    public function ResendActivationCodeChange(Request $request)
    {
        $appCode = $request->header('App-Code');
        try {

            $customer = Customer::where('id', $request->authData['id'])
                ->first(['id', 'country_id','editable_code', 'mobile', 'access_token', 'first_name', 'last_name', 'status', 'active', 'lang', 'is_show']);

            $verify_code = rand(pow(10, 4 - 1), pow(10, 4) - 1);

            $customer->update(['editable_code' => $verify_code]);

            $this->SMS->SendSMS($appCode,$customer->id, $customer->editable_code, 0);

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }


        return $this->createResponse('Message Send Succes', ['new_data' => ['id' => $customer->id, 'country_id' => $customer->country_id, 'mobile' => $customer->new_mobile, 'verify_code' => $customer->editable_code]]);


    }




}
