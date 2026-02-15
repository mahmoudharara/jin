<?php

namespace Modules\API\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerAddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        return [
            'id' => $this->id,
            'name' => $this->name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'location_id' => $this->location_id,
            'icon' => $this->icon ? image_url_locations($this['icon']) : '',
            'full_address' => $this->getFullAddress()  ,
            'places' => CustomerAddressPlaceResource::collection($this->Places),
            'status' => !(boolean)$this->status, // can edit name or not



        ];    }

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

    public function serializeForFind($request)
    {
        return array_merge($this->toArray($request), [

        ]);
    }
}
