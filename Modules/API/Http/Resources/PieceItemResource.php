<?php

namespace Modules\API\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class PieceItemResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => (int)$this->id,
            'text' => (string)$this->locale_text,
            'related_to' => (int)$this->related_to,
            'related_to_id' => $this->value,
            'value' => (string)$this->item_value,
            'image' => $this->image,
            'image_url' => image_url_files($this->image),
            'category_id' => $this->related_to == 3  ? $this->category ? $this->category->id : '' : '',
//            $this->mergeWhen($this->related_to == 3 , [
//                'category_id' => $,
//            ]),

//            'locations' => LocationResource::collection($this->getLocations()),
        ];
    }
}
