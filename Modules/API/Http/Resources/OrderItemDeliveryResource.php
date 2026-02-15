<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use App\CustomerFavorite;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class OrderItemDeliveryResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        return [
            'id' => $this->id,
            'item_id' => $this->item->id,
            'locale_name' => $this->item->getAttributeByLocale($this->item->name),
            'image' => $this->item['image'] ? image_url($this->item['image']) : '',
            'local_details' => $this->getAttributeByLocale($this->item->details),
            'price' => json_decode($this->data)->price,
            'discount_price' => json_decode($this->data)->discount_price,
            'quantity' => $this->quantity,
            'is_fetched' => $this->is_fetched,
            'total_price' => $this->total_price,
            'local_unit' => $this->item->getAttributeByLocale($this->item->unit),
            'note' => $this->note,


        ];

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
