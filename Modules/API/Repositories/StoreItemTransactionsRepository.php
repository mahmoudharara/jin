<?php

namespace Modules\API\Repositories;
use App\Customer;
use App\CustomerAddresses;
use App\Locations;
use App\Orders;

use App\StoreItem;
use App\StoreItemTransactions;
use App\TimeWorkingDaily;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\API\Http\Resources\OrderResource;
use Modules\Core\Http\Resources\BaseResource;
use Modules\Core\Repositories\Api\BaseRepository;

class StoreItemTransactionsRepository extends BaseRepository
{
    /**
     * repo. orders
     * @author
     * @var string
     */
    public $model = StoreItemTransactions::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = BaseResource::class;




    public function saving($model, Request $request)
    {
        $imports = StoreItemTransactions::where('item_id' , $model->item_id)->where('location_id' , $model->location_id)->imports()->sum('amount');
        $exports = StoreItemTransactions::where('item_id' , $model->item_id)->where('location_id' , $model->location_id)->exports()->sum('amount');

        StoreItem::updateOrCreate(
            ['item_id' => $model->item_id, 'location_id' => $model->location_id],
            ['amount' => $imports - $exports ]
        );


        return $model;
    }
}
