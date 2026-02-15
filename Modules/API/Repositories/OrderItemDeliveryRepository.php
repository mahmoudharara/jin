<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\Customer;
use App\CustomerAddresses;
use App\CustomerPlaces;
use App\Items;
use App\LocationData;
use App\Locations;

use App\LocationsWorkTime;
use App\OrderItems;
use App\Orders;
use App\StoreItemTransactions;
use App\TimeWorkingDaily;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Modules\API\Http\Resources\CustomerAddressResource;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Http\Resources\LocationResource;
use Modules\API\Http\Resources\OrderItemDeliveryResource;
use Modules\API\Http\Resources\OrderItemResource;
use Modules\API\Http\Resources\OrderResource;
use Modules\API\Http\Resources\WorkingTimeResource;
use Modules\Core\Repositories\Api\BaseRepository;

class OrderItemDeliveryRepository extends BaseRepository
{
    /**
     * repo. orders
     * @author
     * @var string
     */
    public $model = OrderItems::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = OrderItemDeliveryResource::class;

    public function getQuery()
    {
        $q = parent::getQuery();

        $order_ids = Orders::where(function ($q){
            $q->where('delivery_id', auth_delivery()->id)->orWhere('maker_id',  auth_delivery()->id);
        })
          ->pluck('id')->toArray();
//        ->whereDate('order_date', Carbon::today())

        $q = $q->whereIn('order_id', $order_ids)->where('is_fetched',2)->has('item');

        return $q;
    }

    public function update(Request $request, $id)
    {

        $model = OrderItems::find($id);

        $model->fill($this->getAttributes($request));

        $model->update();


        return $this->updated($model->refresh(), $request);
    }



}
