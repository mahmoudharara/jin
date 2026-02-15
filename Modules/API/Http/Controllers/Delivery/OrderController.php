<?php


namespace Modules\API\Http\Controllers\Delivery;


use App\Country;
use App\Orders;
use Illuminate\Http\Request;
use Modules\Admin\Http\Controllers\NotificationController;
use Modules\API\Http\Resources\PlaceResource;
use Modules\API\Repositories\OrderDeliveryRepository;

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
     * @var OrderDeliveryRepository
     */
    protected $repository = OrderDeliveryRepository::class;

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
    /**
     * fetch all resources
     *
     * @return mixed
     * @author WeSSaM
     */
    public function index()
    {
        $model = $this->__getRepository()->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }

  public function places(){
      $country=  Country::find(auth_delivery()->country_id);
      $places = PlaceResource::collection($country->places);
      return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]),  $places, $this->showAdditionalData());



  }

  public function updateStatus(Request $request, $id)
    {
        $model = Orders::find($id);

        $model->update($request->all());

        $country_id  = $model->customer_data->country->id;
        $app_id  = $model->customer_data->country->app_id;
        $message = ['save'=> false ,'type'=>'home',
            'title'=>trans('lang.'.$model->delivery_status_key.'_title'),
            'body' => __('lang.'.$model->delivery_status_key.'_body',['attribute'=>$model->getDeliveryStatusName()])];

        $country= Country::find($country_id);
        send_notification_for_customers($message,optional($country->apps)->code,$model->customer_data);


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
                'click_action' => '.Activity.NotificationActivity',

            ],
        );
//        $this->notify($fields);


        $this->firestoreRepository->set("apps/$app_id/countries/$country_id/orders/$model->id", $model->toArray());
        return $this->updated($model->refresh(), $request);
    }
}
