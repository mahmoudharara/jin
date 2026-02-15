<?php


namespace Modules\API\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class BrandResource extends BaseResource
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
            'name' => $this->getAttributeByLocale($this->name),
            'locale_name' => $this->getAttributeByLocale($this->name),
            'image_url' => image_url_files($this->image),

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
            'items' => ItemResource::collection($this->items)
        ]);
    }


}
