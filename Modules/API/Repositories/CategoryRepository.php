<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use Modules\API\Http\Resources\CategoryResource;
use Modules\Core\Repositories\Api\BaseRepository;

class CategoryRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */



    public $model = Category::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = CategoryResource::class;

    public function getQuery()
    {
        $q = parent::getQuery();
            $q = $q->where('country_id', request()->country_id)->active();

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
