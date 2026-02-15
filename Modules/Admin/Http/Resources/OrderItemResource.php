<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class OrderItemResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'total_price' => $this->total_price,
            'quantity' => $this->quantity,
            'customer_name' => @$this->order->customer_name,
            'order_id' => $this->order_id,
            'name' => @$this->item->name_ar,
            'barcode' => @$this->item->barcode,
            'price' => $this->total_price/$this->quantity,
//            'price' => @$this->item->price,
            'is_checked' => $this->is_checked,
            'checked' => $this->is_checked == $this->quantity ?true :false ,
            'image_url' => url('files/'.@$this->item->image),
            'is_gift' => $this->is_gift,
            'note' => $this->note,
            'item' =>isset($this->item) ?  (new ItemResource($this->item))->toArray($request) : [],
            'diff_order_created_at' => diff_timestamp(@$this->item->created_at)
        ];
        return $data;
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return array_merge($this->toArray($request), [

        ]);
    }

    public function serializeForPreview($request)
    {
        return array_merge($this->toArray($request), [
            'order' => (new OrderResource($this->order))->toArray($request),
        ]);
    }


}
