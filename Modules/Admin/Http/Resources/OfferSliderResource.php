<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class OfferSliderResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $translatedImage = $this->appendTranslatedAttributes($request, 'image', true);
        $data = [
            'id' => $this->id,
            'type_text' => $this->type_text,
            'is_active' => $this->is_active
        ];
        return array_merge($data, $translatedImage);
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return array_merge($this->toArray($request),[
            'type' => $this->type,
            'url' => $this->url,
            'customer_type' => $this->customer_type,
            'section_id' => $this->section_id,
            'item_ids' => $this->item_ids,
            'locations' => json_decode($this->locations),
//            'section_id',
//            'item_ids',
//            'is_active',
//            'locations',
//            'to_all',
//            'image'
        ]);
    }
}
