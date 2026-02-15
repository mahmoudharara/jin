<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class LanguageResource extends BaseResource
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
            'locale' => $this->locale,
            'value' => $this->value,
            'icon' => $this->icon,
            'direction' => $this->direction,

        ];
    }


}
