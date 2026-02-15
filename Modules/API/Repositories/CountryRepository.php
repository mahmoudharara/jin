<?php

namespace Modules\API\Repositories;


use App\AppsModel;

use App\Country;
use Modules\API\Http\Resources\CountryResource;
use Modules\Core\Repositories\Api\BaseRepository;

class CountryRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = Country::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = CountryResource::class;


    public function getQuery()
    {
        $q = parent::getQuery();

        if (request()->app_code)
          $app =   AppsModel::where('code',request()->app_code)->first();

//dd($app);
        if (isset($app) &&  $app)
            $q= $q->where('app_id',$app->id);

            return $q;
    }





}
