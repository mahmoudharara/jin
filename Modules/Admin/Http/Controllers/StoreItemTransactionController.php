<?php

namespace Modules\Admin\Http\Controllers;


use App\Items;
//use App\StoreItem;

use App\Locations;
use App\StoreItemTransactions;
use App\transactions;
use Illuminate\Http\Request;
use Modules\Admin\Entities\Item;
use Modules\Admin\Entities\StoreItem;
use Modules\Admin\Http\Resources\ItemResource;
use Modules\Admin\Http\Resources\LocationResource;
use Modules\Admin\Http\Resources\TransactionsResource;
use Modules\Admin\Repositories\StoreItemRepository;
use Modules\Admin\Repositories\StoreItemTransactionRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class StoreItemTransactionController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var StoreItemRepository
     */
    protected $repository = StoreItemTransactionRepository::class;

    /**
     * endpoint's model.
     * @author WeSSaM
     * @var StoreItemRepository
     */
    protected $model = StoreItemTransactions::class;
    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;


    public function transactions($id , $location_id ,Request $request)
    {
        $request['item_id'] = $id;
        $request['location_id'] = $location_id;
        $model = $this->__getRepository()->all();
        $extra['location']  = new LocationResource(Locations::find($location_id));
        $extra['item']  =new ItemResource(Item::find($id));
        $extra['item_store']  = \App\StoreItem::where('item_id',$id)->where('location_id', $location_id)->first();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model,$extra, 0, 200);
    }

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public function transactionsTypes()
    {
        $model = TransactionsResource::collection(transactions::all());
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, 0, 200);
    }

    public static function getModelName()
    {
        return trans('admin.store');
    }

}
