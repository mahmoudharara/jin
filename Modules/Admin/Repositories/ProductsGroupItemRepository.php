<?php

namespace Modules\Admin\Repositories;


use App\GroupItem;
use Illuminate\Http\Request;
use Modules\Admin\Http\Resources\ProductsGroupItemResource;
use Modules\Core\Repositories\Api\BaseRepository;

class ProductsGroupItemRepository extends BaseRepository
{

    /**
     * repo. groups
     * @author WeSSaM
     * @var string
     */
    public $model = GroupItem::class;
    /**
     * repo. resource
     * @author WeSSaM
     * @var string
     */
    public $resource = ProductsGroupItemResource::class;



}
