<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class PieceItemResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return array_merge(parent::toArray($request), [
            'is_active' => (int)$this->is_active,
            'value' => $this->item_value,
            'image_url' => image_url_files($this->image),
//            'locations' => json_decode($this->locations)
        ], $this->appendTranslatedAttributes($request, 'text'));
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return $this->toArray($request);
    }
}
