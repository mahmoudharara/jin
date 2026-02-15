<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class ItemPriceResource extends BaseResource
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
            'price' => $this->price,
            'item_id' => $this->item_id,
            'location_id' => $this->location_id,
            'discount_price' => $this->discount_price,
            'location_name' => (new LocationResource($this->location))->local_name,
            'amount' => @$this->storeItem->amount ?? 0,
            'purchases' => @$this->storeItem && @$this->storeItem->transactions && @$this->storeItem->transactions->where('transaction_type_id', 3)->sum('amount') ?? 0,
            'sales' => @$this->storeItem && @$this->storeItem->transactions && @$this->storeItem->transactions->where('transaction_type_id', 2)->sum('amount') ?? 0

        ];


        return $data;
//        return parent::toArray($request);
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
}
