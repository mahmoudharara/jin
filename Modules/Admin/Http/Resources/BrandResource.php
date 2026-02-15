<?php


namespace Modules\Admin\Http\Resources;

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
        $translated = $this->appendTranslatedAttributes($request, 'name');
        $data = [
            'id' => $this->id,
            'image' => $this->image ,
            'image_url' => image_url_files($this->image) ,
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
