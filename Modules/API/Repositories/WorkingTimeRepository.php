<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\CustomerAddresses;
use App\Locations;

use App\LocationsWorkTime;
use App\TimeWorkingDaily;
use Modules\API\Http\Resources\LocationResource;
use Modules\API\Http\Resources\WorkingTimeResource;
use Modules\Core\Repositories\Api\BaseRepository;

class WorkingTimeRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = LocationsWorkTime::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = WorkingTimeResource::class;



    public function getQuery()
    {
        $q = parent::getQuery();

        if (request()->location_id)
            $q = $q->where('location_id', request()->location_id)->type(request());

        return $q;
    }


    public function __sortBy()
    {
        return 'asc';
    }
    public function __orderBy()
    {
        return 'work_time_id';
    }


}
