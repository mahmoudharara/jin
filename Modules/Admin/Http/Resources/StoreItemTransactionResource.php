<?php


namespace Modules\Admin\Http\Resources;

use App\StoreItem;
use App\StoreItemTransactions;
use Modules\Core\Http\Resources\BaseResource;

class StoreItemTransactionResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $translated = $this->appendTranslatedAttributes($request, 'name');

        $data = [
            'id' => $this->id,
            'price' => $this->price,
            'amount' => $this->amount,
            'order_id' => $this->order_id,
            'item_name' => $this->Items->name_ar,
            'note' => $this->note,
            'transaction_type' => $this->transactions->name_ar ?? '',
            'customer_name' => $this->orders ? $this->orders->customer_data->first_name : "",

        ];

        return array_merge($data, $translated);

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
