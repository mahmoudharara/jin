<?php

namespace Modules\Admin\Repositories;


use App\Category;
use App\Country;
use App\DeliveryTeam;
use App\Items;
use Illuminate\Http\Request;
use Modules\Admin\Http\Resources\CategoryResource;
use Modules\Admin\Http\Resources\CountryResource;
use Modules\Admin\Http\Resources\DeliveryResource;
use Modules\Admin\Http\Resources\ItemResource;
use Modules\Core\Http\Resources\BaseResource;
use Modules\Core\Repositories\Api\BaseRepository;

class DeliveryRepository extends BaseRepository
{
    /**
     * repo. items
     * @author WeSSaM
     * @var string
     */
    public $model = DeliveryTeam::class;
    /**
     * repo. resource
     * @author WeSSaM
     * @var string
     */
    public $resource = DeliveryResource::class;


    public function getQuery()
    {
        $q = parent::getQuery();

        if (auth_user()->role &&  auth_user()->role->country_id  != 0  && is_array(auth()->user()->locations))
            $q =   $q->whereIn('location_id',auth()->user()->locations);

        return $q;
    }




}
