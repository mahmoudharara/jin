<?php


namespace Modules\API\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class CountryLanguageResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        $data = [
            'id' => $this->id,
            'locale' => $this->locale,
            'value' => $this->value,
            'icon' => $this->icon,
            'direction' => $this->direction,
        ];
        return $data;

    }


}
