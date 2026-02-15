<?php


namespace Modules\API\Http\Controllers\Delivery;


use App\Country;
use App\Items;
use App\OrderItems;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Admin\Http\Controllers\NotificationController;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Http\Resources\PlaceResource;
use Modules\API\Repositories\OrderDeliveryRepository;

use Modules\API\Repositories\OrderItemDeliveryRepository;
use Modules\API\Repositories\OrderItemRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

use Modules\Core\Repositories\Api\BaseRepository;
use Modules\Core\Repositories\FirestoreRepository;


/**
 * Class OrderController
 * @author
 */
class OrderItemController extends BaseEndpoint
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
    protected $repository = OrderItemDeliveryRepository::class;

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

    public function index()
    {
        $model = $this->__getRepository()->get();

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }

    public function inCompleteItems(Request $request)
    {
      $items  =    $this->__getRepository()->getQuery()->get()->groupBy('item_id');
      $array = [] ;
      foreach ($items as $key=>$item){
         $data['item'] = new ItemResource(Items::find($key));
         $data['items'] = $item;
         $data['total_amount'] = collect($item)->sum('quantity');
         if ( $data['item'])
             $array[]=$data;

      }

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $array);

    }


}
