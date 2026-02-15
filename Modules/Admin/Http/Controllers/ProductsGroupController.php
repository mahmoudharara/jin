<?php

namespace Modules\Admin\Http\Controllers;


use Illuminate\Http\Request;
use Modules\Admin\Http\Resources\ProductsGroupResource;
use Modules\Admin\Repositories\ProductsGroupRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class ProductsGroupController extends BaseEndpoint
{
    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var ProductsGroupRepository
     */
    protected $repository = ProductsGroupRepository::class;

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
        return trans('admin.products_group');
    }

    /**
     * @param $id
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function addProductsToGroup($id, Request $request)
    {
        $resource = $this->repositoryInstance->find($id);;
        $resource->items()->sync(array_unique(array_merge($resource->items->pluck('id')->toArray(), $request->products)));
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]));
    }

    /**
     * @param $id
     * @param Request $request
     * @return mixed
     */
    public function orderProducts($id, Request $request)
    {
        $resource = $this->repositoryInstance->find($id);
        $items = collect($request->list)->pluck('id')->toArray();
        $resource->items()->sync([]);
        $resource->items()->sync($items);
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]), (new ProductsGroupResource($resource))->serializeForEdit($request));

    }
}
