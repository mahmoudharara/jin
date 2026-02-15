<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use Carbon\Carbon;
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

        return [
            'id' => $this->id,
            'name' => $this->getAttributeByLocale($this->name),
            'image' => $this->getAttributeByLocale($this->image),
            'image_url' =>image_url_files( $this->getAttributeByLocale($this->image)),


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
