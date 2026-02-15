<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\CustomerAddresses;
use App\Items;
use App\Locations;

use App\LocationsWorkTime;
use App\Market;
use App\TimeWorkingDaily;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Http\Resources\LocationResource;
use Modules\API\Http\Resources\MarketResource;
use Modules\API\Http\Resources\WorkingTimeResource;
use Modules\Core\Repositories\Api\BaseRepository;

class MarketRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = Market::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = MarketResource::class;



    public function getQuery()
    {
        $q = parent::getQuery();

        if (isset(request()->category_id ) && isset( request()->sub_category_id))
            $q = $q->where('category_id',request()->category_id )->where('sub_category_id',request()->sub_category_id )->whereHas('item',function ($innerQuery){
                $innerQuery->active();
            });

//                ->has('item');

        if (isset(request()->location_id ) && request()->location_id)
            $q =   $q->whereHas('storeItem', function ($innerQuery)  {
                $innerQuery->where('location_id', request()->location_id);
            });


        return $q;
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
