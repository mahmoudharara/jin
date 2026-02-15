<?php

namespace Modules\API\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryResource extends JsonResource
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
            'mobile' =>$this->mobile,
            'full_name' =>$this->full_name,
            'type' =>$this->type,
            'status' =>$this->status,
            'device_token' =>$this->device_token,
            'country_id' =>$this->country_id,
            'lang' =>$this->lang,
            'location_id' =>$this->location_id,
            'vehicle_number' =>$this->vehicle_number ,
            'vehicle_type' =>$this->vehicle_type ,
            'app_id' =>$this->country && $this->country->apps ?  $this->country->apps->id : '' ,
            'currency' =>$this->country   ? (new CountryResource( $this->country))->toArray($request)['locale_currency']  : '' ,
            'app_image' =>$this->country && $this->country->apps ?   image_url_files($this->country->apps->image)  : '' ,



        ];

    }
}
