<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\Locations;

use Modules\API\Http\Resources\LocationResource;
use Modules\Core\Repositories\Api\BaseRepository;

class LocationRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = Locations::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = LocationResource::class;

    public function getQuery()
    {
        $q = parent::getQuery();
        if (request()->country_id)
            $q = $q->where('country_id', request()->country_id)->active();

        return $q;
    }


}
