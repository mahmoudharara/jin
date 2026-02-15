<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class SliderResource extends BaseResource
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
        $translatedText = $this->appendTranslatedAttributes($request, 'text');
        $data = [
            'id' => $this->id,
            'active' => (int) $this->active
        ];
        return array_merge($data, $translatedImage, $translatedText);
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
