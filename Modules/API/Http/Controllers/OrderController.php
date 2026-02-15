<?php


namespace Modules\API\Http\Controllers;

use App\DeliveryTeam;
use App\Items;

use App\Orders;
use App\Promo;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

use Modules\Admin\Entities\Place;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Repositories\LocationRepository;
use Modules\API\Repositories\OrderRepository;

use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\FirestoreRepository;


/**
 * Class OrderController
 * @author
 */
class OrderController extends BaseEndpoint
{
    private $firestoreRepository;

    /**
     * AppController constructor.
     * @param FirestoreRepository $firestoreRepository
     * @author WeSSaM
     */
    public function __construct(FirestoreRepository $firestoreRepository)
    {
        $this->firestoreRepository = $firestoreRepository;
        parent::__construct();
    }

    /**
     * endpoint's repo.
     * @author
     * @var LocationRepository
     */
    protected $repository = OrderRepository::class;

    /**
     * endpoint's request
     * .
     * @author
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author
     */
    public static function getModelName()
    {
        return trans('admin.orders');
    }


    public function checkItem(Request $request)
    {
        $errors = [];

        foreach ($request->items as $item) {
            $item_data = (new ItemResource(Items::find($item['item_id'])))->toArray($request);

            $array_data = [
                'item_id' => $item_data['id'],
                'name' => $item_data['locale_name'],
                'image' => $item_data['image'],
            ];

            $price = $item_data['price'];
            if ($item_data['discount_price'] && $item_data['discount_price'] != 0)
                $price = $item_data['discount_price'];


            /**
             * check price
             */
            if ($price != $item['price'])
                $errors[] = array_merge([
                    'data' => $item_data['price'],
                    'type' => 1,
                    'hint' => trans('api_text.changePrice', ['price' => $item['price'], 'priceAfter' => $price]),

                ], $array_data);


            /**
             * check quantity in store
             */

//            && $item_data['amount'] != 0
            if (($item_data['highest_quantity'] < $item['quantity']))
                $errors[] = array_merge([
                    'data' => $item_data['highest_quantity'],
                    'type' => 3,
                    'hint' => trans('api_text.changeLimit', ['limit' => $item_data['highest_quantity']])
                ], $array_data);

            /**
             * check highest quantity
             */

            if ($item_data['amount'] < $item['quantity']) {
                $errors[] = array_merge([
                    'data' => $item_data['amount'],
                    'type' => $item_data['amount']  > 0 ? 2  : 4,
                    'hint' => trans('api_text.changeQuantity', ['quantity' => $item_data['amount']]),
                ], $array_data);
            }

            if (!$item_data['is_active'])
                $errors[] = array_merge([
                    'data' => 0,
                    'type' => 4,
                    'hint' => trans('api_text.StoreError')
                ], $array_data);

            /**
             * check quantity
             */
//            if ($item_data['amount'] == 0 || (($item_data['amount'] - $item['quantity']) < 0 && $item_data['amount'] != 0))
//                $errors[] = array_merge([
//                    'data' => $item_data['amount'],
//                    'type' => 4,
//                    'hint' => trans('api_text.StoreError')
//                ], $array_data);


        }
        return $errors;


    }


    /**
     * @param Request $request
     * @return mixed
     * @throws \Google\Cloud\Core\Exception\NotFoundException
     */
    public function store(Request $request)
    {
//        $data = $this->checkItem($request);

//        if ($data && count($data))
//            return response()->api(SUCCESS_STATUS, trans('lang.error', ['attribute' => static::getModelName()]), $data, [], 101);

        $request->validate($this->__getRequest()->rules(), $this->__getRequest()->messages());
        $model = $this->created($this->__getRepository()->store($request), $request);
        $resource = $this->__getRepository()->getResource();
        $country_id  = $model->customer_data->country->id;
        $app_id  = $model->customer_data->country->app_id;

         $this->sendTelegram($model);
        $this->firestoreRepository->set("apps/$app_id/countries/$country_id/orders/$model->id", $model->toArray());

        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]), (new $resource($model))->serializeForFind($request));
    }

    /**
     * update resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function update(Request $request, $id)
    {
        $request->validate($this->__getRequest()->rules(), $this->__getRequest()->messages());
        $model = $this->updated($this->__getRepository()->update($request, $id), $request);
        $resource = $this->__getRepository()->getResource();
        $messageDelivery = ['save'=> false ,
            'title'=>trans('lang.alert'),
            'body' => __('lang.order_updated_to_marker_body')];
        if ($model->maker_id  ){
            $delivery=DeliveryTeam::find($model->maker_id);
            $delivery?  send_notification_for_deliveries($messageDelivery,$delivery):null;
        }


        $this->sendTelegram($model , 'update'); // send telegrame notification

        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]), (new $resource($model))->serializeForEdit($request));
    }

    /**
     * fetch resource by id
     *
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function delete($id)
    {
        $model = $this->__getRepository()->delete($id);
        $this->sendTelegram($model , 'delete'); // send telegrame notification
        return response()->api(SUCCESS_STATUS, trans('lang.deleted_successfully', ['attribute' => static::getModelName()]), $model);
    }


    public function check(Request $request)
    {
       $place= Place::find($request->header('location_id'));
        $model=[];
        $data = $this->checkItem($request);

        $model['checked_items']=$data && count($data)?$data:[];
        $model['is_open']=$place->is_open;
        
        $model['close_text']=!$place->is_open?$place->getAttributeByLocale($place->close_text).' '.$place->delivery_day:null;
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]),$model);

    }

    public function checkPromo(Request $request)
    {

        $code = Promo::where('codetext', $request->code)->where('country_id',auth_customer()->country_id )->first();

        if (!$code)
            return response()->api(ERROR_RESPONSE, trans('lang.error_promo_code', ['attribute' => static::getModelName()]));

        if ( !$code->active )
            return response()->api(ERROR_RESPONSE, trans('lang.error_not_active', ['attribute' => static::getModelName()]));


        if ( $code->date_to < date('Y-m-d'))
            return response()->api(ERROR_RESPONSE, trans('lang.error_end_date', ['attribute' => static::getModelName()]));

        if (  $code->once && Orders::where('customer_id', auth_customer()->id)->where('id_promo', $code->id)->count() > $code->once)
            return response()->api(ERROR_RESPONSE, trans('lang.error_has_one', ['attribute' => static::getModelName()]));


        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]) , $code);

    }

    public function sendTelegram($order , $type = 'store'){
        $token = $order->location_data->location->token;
        $chat_id = $order->location_data->location->chat_id;
        $customer = $order->customer_data;

//dd($token);
        $notify_type = trans('lang.add_order');
        if ($type == 'update')
            $notify_type =   trans('lang.updated_order');

        if ($type == 'delete')
            $notify_type =   trans('lang.deleted_order');

        try {
            $client = new Client();
            $client->request('POST', 'https://api.telegram.org/bot' . $token . '/sendMessage', [
                'form_params' => [
                    'text' => urldecode(
                        "رقم الطلب :# " . $order->id . "\n" .
                        "العملية :  " . $notify_type . "\n" .
                        "مجموع الطلبية :  " . $order->total_after . "\n" .
                        "الزبون:" . $customer['first_name'] . " " . $customer['last_name'] . "\n"
                    ),
                    'chat_id' => $chat_id
                ]
            ]);
        } catch (\Exception $exception) {
        }
    }


}
