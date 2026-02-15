<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use App\CustomerFavorite;
use Carbon\Carbon;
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

        if (isset($request->is_edit) && (boolean)$request->is_edit){
            $item =  array_merge((new ItemResource($this->item))->toArray($request), [
                'quantity' => $this->quantity,
                'note' => $this->note,
            ]);
            return $item;
        }

        else {
            return [
                'id' => $this->item->id,
                'locale_name' => $this->item->getAttributeByLocale($this->item->name),
                'image' => $this->item['image'] ? image_url($this->item['image']) : $this->item['image_link'],
                'local_details' => $this->getAttributeByLocale($this->item->details),
                'price' => $this->total_price / $this->quantity,
                'discount_price' => null,
                'quantity' => $this->quantity,
                'is_fetched' => $this->is_fetched,
                'total_price' => $this->total_price,
                'local_unit' => $this->item->getAttributeByLocale($this->item->unit),
                'note' => $this->note,


            ];
        }


    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return ItemResource
     */
    public function serializeForEdit($request)
    {

        return new ItemResource($this->item);
    }
}
