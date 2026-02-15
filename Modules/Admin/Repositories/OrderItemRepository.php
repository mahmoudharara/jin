<?php

namespace Modules\Admin\Repositories;


use App\Items;
use App\OrderItems;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Admin\Entities\BasicOrder;
use Modules\Admin\Entities\PreviousOrder;
use Modules\Admin\Entities\TodayOrder;
use Modules\Admin\Http\Resources\OrderItemResource;
use Modules\Admin\Http\Resources\OrderResource;
use Modules\API\Http\Resources\ItemResource;
use Modules\Core\Repositories\Api\BaseRepository;

class OrderItemRepository extends BaseRepository
{
    /**
     * repo. items
     * @author WeSSaM
     * @var string
     */
    public $model = OrderItems::class;

    /**
     * repo. resource
     * @author WeSSaM
     * @var string
     */
    public $resource = OrderItemResource::class;

    /**
     * get Query
     * if user passed filter
     * otherwise
     * return the model
     * @return mixed
     * @throws \Exception
     */
    public function getQuery()
    {
        $q = parent::getQuery();
        if (request()->has('filtered_item_id') && request()->get('filtered_item_id'))
            $q = $q->where('item_id', request()->get('filtered_item_id'));

        return $q;
    }
    public function store(Request $request)
    {
//         $request['data'] =
        $item =  (new ItemResource(Items::find($request->item_id)))->toArray($request);
        $request['data'] =json_encode($item) ;
        $request['price'] = $item['price'];
        $request['total_price'] = $item['price'] * $request['quantity']  ;

        return $this->created($this->__getModel()->create($this->getAttributes($request)), $request);
    }



}
