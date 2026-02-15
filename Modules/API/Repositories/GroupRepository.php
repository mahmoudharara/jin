<?php

namespace Modules\API\Repositories;


use App\Brands;
use App\Category;
//use Illuminate\Http\Request;

use App\Group;
use Modules\API\Http\Resources\BrandResource;
use Modules\API\Http\Resources\CategoryResource;
use Modules\API\Http\Resources\GroupResource;
use Modules\Core\Repositories\Api\BaseRepository;

class GroupRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = Group::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = GroupResource::class;




}
