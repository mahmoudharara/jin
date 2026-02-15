<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\SubCategory;
use Modules\API\Http\Resources\CategoryResource;
use Modules\API\Http\Resources\SubCategoryResource;
use Modules\Core\Repositories\Api\BaseRepository;

class SubCategoryRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */

public $findWith= ['items'];
    public $model = SubCategory::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = SubCategoryResource::class;

//    public function getQuery()
//    {
//        $q = parent::getQuery();
//            $q = $q->where('country_id', request()->country_id)->active();
//
//        return $q;
//    }
    public function __sortBy()
    {
        return 'asc';
    }
    public function __orderBy()
    {
        return 'ordered';
    }


}
