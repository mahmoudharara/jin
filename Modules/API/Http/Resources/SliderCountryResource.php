<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class SliderCountryResource extends BaseResource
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
            'image' =>  $this->image ? image_url($this->getAttributeByLocale($this->image)) : '',
            'text' =>   $this->getAttributeByLocale($this->text),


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

        ]);
    }


}
