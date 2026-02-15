<?php

namespace Modules\API\Repositories;


use App\Brands;
use App\Category;
//use Illuminate\Http\Request;

use Modules\API\Http\Resources\BrandResource;
use Modules\API\Http\Resources\CategoryResource;
use Modules\Core\Repositories\Api\BaseRepository;

class BrandRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = Brands::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = BrandResource::class;

    public function getQuery()
    {
        $q = parent::getQuery();
            $q = $q->where('country_id', request()->country_id)->active();

        return $q;
    }


}
