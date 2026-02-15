<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class ProductsGroupResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = parent::toArray($request);
        return array_merge(
            $data,
            [
                'image' => $this->image,
                'image_url' => image_url_files($this->image)
            ],
            $this->appendTranslatedAttributes($request, 'name'),
            $this->appendTranslatedAttributes($request, 'description')
        );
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
            'items' => ProductsGroupItemResource::collection($this->items)
        ]);
    }
}
