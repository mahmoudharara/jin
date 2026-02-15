<?php


namespace Modules\Admin\Http\Controllers;


use App\Category;
use App\Country;
use App\Customer;
use App\CustomerNotification;
use App\CustomerNotificationSender;
use App\Notifications\NewCustomer;
use App\Notifications\NewOrders;
use Illuminate\Http\Request;
use Modules\Admin\Http\Resources\NotificationResource;
use Modules\Admin\Repositories\NotificationRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class NotificationController extends BaseEndpoint
{
    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var NotificationRepository
     */
    protected $repository = NotificationRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.notification');
    }


    public function index()
    {
        $notifications = auth_user()->notifications()->paginate(10);
        $resourceResult = NotificationResource::collection($notifications->getCollection());
        $notifications->setCollection(collect($resourceResult));
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $notifications);
    }

    /**
     * get latest notification for customer and orders
     * take latest 10 notifications only
     *
     * @return mixed
     * @author WeSSaM
     */
    public function latestNotification()
    {
        $data['customers'] = NotificationResource::collection(auth_user()->notifications()->where('type', NewCustomer::class)->take(7)->get());
        $data['orders'] = NotificationResource::collection(auth_user()->notifications()->where('type', NewOrders::class)->take(7)->get());
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $data);
    }


    /**
     * @param Request $request
     * @return mixed
     */
    public function send(Request $request)
    {

        $title = $request->title;
        $body = $request->message;
        $type = $request->type;
        $url = $type == 4 ? $request->url : null;
        $category = Category::find($request->category_id) ?? null;

        $item_id = $type == 5 ? $request->item_id : null;
        $image = $request->image_large ? $this->uploadFromBase64Notify($request->image_large)['file_name'] : null;

        $customer = Customer::where('device_token', '!=', null)
            ->where('country_id', auth()->user()->current_country)
            ->groupBy('device_token')
            ->OrderBy('id', 'desc')->whereIn('id', [3610, 3976]);


        $notficationData = [
            "title" => $title,
            "body" => $body,
            "MessageTitle" => $title,
            "MessageBody" => $body,
            "MessageLink" => image_url_notification($image),
            'MessageType' => $type,
            'MessageUrls' => $url ?? '',
            'MessageCategoryId' => $request->category_id ?? 0,
            'MessageItemId' => $item_id ?? 0,
            'Position' => $category->ordered ?? 0,
        ];

        if ($request->device_type == 1)
            $customer = $customer->where('type', 1);

        if ($request->device_type == 2)
            $customer = $customer->where('type', 2);


        $this->proccessNotification($customer->get(), $notficationData, $request);

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), []);

    }

    /**
     * @param $customer
     * @param $notfication
     * @param $request
     */
    public function proccessNotification($customer, $notfication, $request)
    {

//        if (isset($request->location_id))
//            $customer = $customer->where('region', $request->location_id);

        $chunks = $customer->chunk(50);

        foreach ($chunks as $chunk) {

            $deviceTokens = $chunk->pluck('device_token')->toArray();
            $ids = $chunk->pluck('id')->toArray();

            CustomerNotificationSender::create([
                "device_token" => json_encode($deviceTokens),
                "data" => json_encode($notfication),
                'title' => $notfication['MessageTitle'],
                'body' => $notfication['MessageBody'],
                'link' => $notfication['MessageLink'],
                'type' => $notfication['MessageType'],
                'url' => $notfication['MessageUrls'],
                'category_id' => $notfication['MessageCategoryId'],
                'item_id' => $notfication['MessageItemId'],
                'device' => 1,
                'data_base' => 1,
                'position' => $notfication['Position'],
                'ids' => json_encode($ids)
            ]);
        }

        $this->SendNotification();
    }


    public function customerNotificationSave($data)
    {

        $ids = json_decode($data->ids);

        if ($ids && count($ids) != 0) {

            $notfication = [
                "title_ar" => $data['title'],
                "title_tr" => $data['title'],
                "title" => $data['title'],
                "body" => $data['body'],
                "image" => $data['link'],
                'type' => $data['type'],
                'url' => $data['url'],
                'category_id' => $data['category_id'],
                'item_id' => $data['item_id'],
                'position' => $data['position'],
            ];

//            dd($notfication);
            for ($x = 0; $x < count($ids); $x++) {
                $array[] = [
                    'customer_id' => $ids[$x],
                    'data' => json_encode($notfication),
                ];


            }

            CustomerNotification::insert($array);
            $array = [];

        }
    }

    public function SendNotification()
    {

        $data = CustomerNotificationSender::OrderBy('id', 'asc')->first();

        $this->customerNotificationSave($data);
        $fields = array(
            'registration_ids' => json_decode($data['device_token']),
            'notification' => [
                'title' => $data['title'],
                'body' => $data['body'],
                'image' => $data['link'],
                'sound' => 'default',
                'click_action' => '.Activity.NotificationActivity',

            ],
            'data' => json_decode($data['data']),
            'mutable_content' => true,
        );
//        dd($fields);
        $result = $this->notify($fields);

        if ($result)
            $data->delete();

        return $data;
    }

    public function notify($fields)
    {


        $url = 'https://fcm.googleapis.com/fcm/send';

        $headers = array(
            'Authorization: key=' . env('FCM_SERVER_KEY'),
            'Content-Type: application/json'
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }

    public function sendNotify(Request $request)
    {
        $image = $request->image_large ? $this->uploadFromBase64Notify($request->image_large)['file_name'] : null;
        $type = $request->type ?? null;
        $url = $type == 4 ? $request->url : null;
        $category_id = $type == 6 ? $request->category_id : null;
        $item_id = $type == 5 ? $request->item_id : null;

        $value=$this->getValueByKey($request->type);

        $data = [
            'type' => 'notification',
            'steering_type' => $value,
            'url' => (string)$url,
            'category_id' => (string)($category_id ?? 0),
            'item_id' => (string)($item_id ?? 0),
            'title' => $request->title,
            'body' => $request->message,
            'image' => $image ? image_url_notification($image) : null,
        ];
        $customers = Customer::query()->where('country_id', auth()->user()->current_country);

        if ($request->device == 1)
            $customers=   $customers->where('type', 1);
        if ($request->device == 2)
            $customers=  $customers->where('type', 2);

             $country= Country::find(auth()->user()->current_country);

        send_notification_for_customers($data,optional($country->apps)->code,$customers->get());
        return response()->api(SUCCESS_STATUS, trans('admin::messages.send_notify_success'));
    }

    public function data()
    {
        return [
            '6' => 'category',
            '5' => 'item',
            '4' => 'link'
        ];
    }

    public function getValueByKey($type)
    {
        foreach ($this->data() as $key => $value) {
            if ($key == $type)
                return $value;


        }


    }
}
