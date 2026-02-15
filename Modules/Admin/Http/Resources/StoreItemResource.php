<?php


namespace Modules\Admin\Http\Resources;

use App\StoreItem;
use App\StoreItemTransactions;
use Modules\Core\Http\Resources\BaseResource;

class StoreItemResource extends BaseResource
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
        $storeItem = StoreItem::where(['item_id'=>$this->id,'location_id'=>$request->location_id])->first();
        $data = [
            'id' => $this->id,
            'price' => $this->price,
            'amount' => $storeItem ? $storeItem->amount  : null,
            'category' =>   (new CategoryResource($this->category))->locale_name ?? '',
            'locale_unit' =>  $this->getAttributeByLocale($this->unit),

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
