<?php

namespace Modules\API\Repositories\v1;


use App\Category;
//use Illuminate\Http\Request;

use App\CustomerAddresses;
use App\Items;
use App\ItemView;
use App\Locations;

use App\LocationsWorkTime;
use App\Market;
use App\StoreItem;
use App\TimeWorkingDaily;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Http\Resources\LocationResource;
use Modules\API\Http\Resources\MarketResource;
use Modules\API\Http\Resources\WorkingTimeResource;
use Modules\Core\Repositories\Api\BaseRepository;

class ItemRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model =ItemView::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = \Modules\API\Http\Resources\v1\ItemResource::class;



    public function getQuery()
    {
        $q = parent::getQuery();

        if (request()->key)
            $q = $q->searchApi(request());

//        $location=Locations::find(request()->location_id );
//        if (isset(request()->location_id ) && request()->location_id&& !optional($location)->connect_with_sulala_moll){
//            $items_id = StoreItem::where('location_id',request()->location_id )->pluck('item_id')->toArray();
//            $q = $q->whereIn('id',$items_id);
//        }

//            $q =   $q->whereHas('storeItem', function ($innerQuery)  {
//                $innerQuery->where('location_id', request()->location_id);
//            });



        return $q->active();
    }
    public function __sortBy()
    {
        return 'asc';
    }
    public function __orderBy()
    {
        return 'ordered';
    }


}
