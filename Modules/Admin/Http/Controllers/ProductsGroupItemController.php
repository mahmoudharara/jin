<?php

namespace Modules\Admin\Http\Controllers;


use Modules\Admin\Repositories\ProductsGroupItemRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class ProductsGroupItemController extends BaseEndpoint
{
    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var ProductsGroupItemRepository
     */
    protected $repository = ProductsGroupItemRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.products_group_item');
    }
}
