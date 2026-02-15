<?php

namespace Modules\API\Repositories;

use App\Customer;
use App\CustomerAddresses;
use App\Locations;
use App\Orders;

use App\StoreItemTransactions;
use App\TimeWorkingDaily;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\API\Http\Resources\OrderDeliveryResource;
use Modules\API\Http\Resources\OrderResource;
use Modules\Core\Repositories\Api\BaseRepository;

class OrderDeliveryRepository extends BaseRepository
{
    /**
     * repo. orders
     * @author
     * @var string
     */
    public $model = Orders::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = OrderDeliveryResource::class;

    public function getQuery()
    {
        $q = parent::getQuery();
       $q = $q->whereDate('order_date', Carbon::today()) ;
        $q = $q ->where(function ($q){
            $q->where('delivery_id', auth_delivery()->id)->orWhere('maker_id',  auth_delivery()->id);
        });


        if (request()->type == 'open')
            $q = $q->where('delivery_status', '!=', 3);

        if (request()->type == 'close')
            $q = $q->where('delivery_status', 3);


        return $q;
    }



}
