<?php


namespace Modules\Admin\Http\Resources;

use App\DeliveryTeam;
use App\Locations;
use Modules\Core\Http\Resources\BaseResource;

class DeliveryResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        return parent::toArray($request);

    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */

    public function serializeForFind($request)
    {
        return array_merge($this->toArray($request) , [
            'locations'=> Locations::where('country_id',auth_user()->current_country)->get(),

        ]);
    }

    public function serializeForEdit($request)
    {

        return array_merge($this->toArray($request) , [
            'locations'=> Locations::where('country_id',auth_user()->current_country)->get(),

        ]);
//        return $this->toArray($request);
    }
}
