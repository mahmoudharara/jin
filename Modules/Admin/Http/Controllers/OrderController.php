<?php

namespace Modules\Admin\Http\Controllers;


use App\Country;
use App\Customer;
use App\DeliveryTeam;
use App\Items;
use App\OrderItems;
use App\Orders;
use App\Units;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Modules\Admin\Entities\PreviousOrder;
use Modules\Admin\Entities\TodayOrder;
use Modules\Admin\Entities\TomorrowOrder;
use Modules\Admin\Http\Resources\OrderItemResource;
use Modules\Admin\Http\Resources\OrderResource;
use Modules\Admin\Repositories\OrderRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\FirestoreRepository;

class OrderController extends BaseEndpoint
{
    private $firestoreRepository;

    /**
     * overwrite __construct to set order model to repo by selected type
     *
     * OrderController constructor.
     * @param FirestoreRepository $firestoreRepository
     * @author WeSSaM
     */
    public function __construct(FirestoreRepository $firestoreRepository)
    {

        $this->firestoreRepository = $firestoreRepository;


        parent::__construct();
        switch (request()->get('type')) {
            case 'previous' :
                $this->repositoryInstance->setModel(PreviousOrder::class);
                break;
            case 'tomorrow' :
                $this->repositoryInstance->setModel(TomorrowOrder::class);
                break;
            default :
                $this->repositoryInstance->setModel(TodayOrder::class);
                break;
        }
    }

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var OrderRepository
     */
    protected $repository = OrderRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;


    /**
     * append extra data to index json response
     *
     * @param array $data
     * @return array
     * @author WeSSaM
     */
    public function indexAdditionalData($data = [])
    {
        $q = $this->repositoryInstance->originalQuery();
        return [
            'remaining' => (clone $q)->remaining()->count(),
            'in_progress' => (clone $q)->inProgress()->count(),
            'in_delivered' => (clone $q)->inDelivered()->count(),
            'delivered' => (clone $q)->delivered()->count(),
        ];
    }


    /**
     * @param $id
     * @param $barcode
     * @return mixed
     * @author Emad
     */
    public function checkQuantity($id, $barcode)
    {
        $item = Items::where('barcode', trim($barcode))->first();

        if (!$item)
            return response()->api(ERROR_RESPONSE, trans('lang.not_found_error', ['attribute' => static::getModelName()]), []);

        $data = OrderItems::where('item_id', $item->id)->where('order_id', $id)->first();

        if ($data && $data['quantity'] == $data['is_checked'])
            return response()->api(ERROR_RESPONSE, trans('lang.error_quantity', ['attribute' => static::getModelName()]), ['is_checked' => false]);

        OrderItems::where('item_id', $item->id)->where('order_id', $id)->update(['is_checked' => $data['is_checked'] + 1]);

        return response()->api(SUCCESS_RESPONSE, trans('lang.saved_successfully', ['attribute' => static::getModelName()]), []);
    }

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.order');
    }

    public function print(Request $request, $id)
    {

        if ($request->language)
            app()->setLocale($request->language);

        $data =  new OrderResource(Orders::find($id));
        $data['items'] = OrderItemResource::collection($data->items)->toArray($request);

        $logo = $data->customer_data->country->apps->print_image;


        return view('print.billing', ['data' => $data, 'logo_print' => $logo]);
    }
    public function updateStatus(Request $request, $id)
    {
        $model = Orders::find($id);

        $model->update($request->all());

        $country_id  = $model->customer_data->country->id;
        $app_id  = $model->customer_data->country->app_id;


        $this->firestoreRepository->set("apps/$app_id/countries/$country_id/orders/$model->id", $model->toArray());

        $message = ['save'=> false ,'type'=>'home',
            'title'=>trans('lang.'.$model->delivery_status_key.'_title'),
            'body' => __('lang.'.$model->delivery_status_key.'_body',['attribute'=>$model->getDeliveryStatusName()])];

        $country= Country::find($country_id);
        send_notification_for_customers($message,optional($country->apps)->code,$model->customer_data);



        $notificationInstance = new NotificationController();

        $fields = array(
            'to' => $model->customer_details->device_token ?? '',
            'notification' => [
                'title' => trans('lang.order_status'),
                'body' =>  $model->getDeliveryStatusName(),
                'sound' => 'default',
                'click_action' => '.Activity.NotificationActivity',

            ],
            'data' => [
                'title' =>   trans('lang.order_status'),
                'body' =>  $model->getDeliveryStatusName(),
                'sound' => 'default',
//                'click_action' => '.Activity.NotificationActivity',

            ],
        );

//        $notificationInstance->notify($fields);
        return $this->updated($model->refresh(), $request);
    }

}
