<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class FeatureResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $translatedName = $this->appendTranslatedAttributes($request, 'name');
        $translatedImage = $this->appendTranslatedAttributes($request, 'image', true);

        $data = [
            'id' => $this->id,
            'image_url'=>image_url_files($this->image)

        ];


        return array_merge($data, $translatedName);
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
