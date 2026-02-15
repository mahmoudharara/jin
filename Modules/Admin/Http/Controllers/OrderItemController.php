<?php

namespace Modules\Admin\Http\Controllers;


use Illuminate\Http\Request;
use Modules\Admin\Repositories\OrderItemRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class OrderItemController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var OrderItemRepository
     */
    protected $repository = OrderItemRepository::class;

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
        return trans('admin.order_item');
    }

    public function updateQuantity($id, Request $request)
    {
        $resource = $this->repositoryInstance->find($id);
        $data = json_decode($resource->data);
        $price = isset($data->price) ? $data->price : (double)@$resource->item->price;
        return parent::update(new Request(['total_price' => $price * $request->quantity, 'quantity' => $request->quantity]), $id);
    }


}
