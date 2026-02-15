<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class AddressResource extends BaseResource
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
            'customer_id' => $this->customer_id,
            'name' => $this->name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'icon' => $this->icon,
            'country_id' => $this->country_id,
            'location_id' => $this->location_id,
            'status' => $this->status,
            'places' => AddressPlaceResource::collection($this->Places),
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
