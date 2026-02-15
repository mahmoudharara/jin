<?php

namespace Modules\API\Repositories\v1;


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


    public $model = SubCategory::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = \Modules\API\Http\Resources\v1\SubCategoryResource::class;


    public function __sortBy()
    {
        return 'asc';
    }
    public function __orderBy()
    {
        return 'ordered';
    }


}
