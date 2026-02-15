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
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Modules\API\Http\Resources\CustomerAddressResource;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Http\Resources\LocationResource;
use Modules\API\Http\Resources\OrderResource;
use Modules\API\Http\Resources\WorkingTimeResource;
use Modules\Core\Repositories\Api\BaseRepository;

class OrderItemRepository extends BaseRepository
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
    public $resource = OrderResource::class;

    public function getQuery()
    {
        $q = parent::getQuery();
        $q = $q->where('customer_id', auth_customer()->id);

        if (request()->type == 'open')
            $q = $q->where('delivery_status', '!=', 3);

        if (request()->type == 'close')
            $q = $q->where('delivery_status', 3);


        return $q;
    }

    public function newStore(Request $request, $order, $data)
    {
        $request['location_id'] = $order->location_data->location_id;
        $item = (new ItemResource(Items::find($data['item_id'])))->toArray($request);
        $data['order_id'] = $order->id;
        $data['data'] = json_encode($item);
        $data['location_id'] = $request->location_id;
        $data['transaction_type_id'] = StoreItemTransactions::BUY;
        $data['total_price'] = $item['discount_price'] ? $item['discount_price'] * $data['quantity'] : $item['price'] * $data['quantity'];
        $item = parent::store(new Request($data));

        return $item;
    }

    public function saving($model, Request $request)
    {

        $request['amount'] = $request->quantity;
        $location = Locations::find($request->location_id);

        $storeOrderItemTransactionRepo = new StoreItemTransactionsRepository();

        if ($location && $location['store_status'] == 1)
            $storeOrderItemTransactionRepo->store($request);

        return $model;
    }

}
