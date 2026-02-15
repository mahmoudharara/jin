<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\CustomerAddresses;
use App\Items;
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
    public $model = Items::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = ItemResource::class;



    public function getQuery()
    {
        $q = parent::getQuery();

        if (request()->key)
            $q = $q->searchApi(request());
        if (!request()->location_id)
            $q->where('price','>',0);
        $location=Locations::find(request()->location_id );
        if (isset(request()->location_id ) && request()->location_id&& !optional($location)->connect_with_sulala_moll){
            $items_id = StoreItem::where('location_id',request()->location_id )->pluck('item_id')->toArray();
            $q = $q->whereIn('id',$items_id);
        }
                    if (optional($location)->connect_with_sulala_moll)
                        $q=  $q->whereHas('sulalaItem', function ($innerQuery)use($location)  {
            $innerQuery->where('price','>',0)->where('quantity','>',optional($location)->error_coefficient);
         });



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
