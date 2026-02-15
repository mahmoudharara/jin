<?php

namespace Modules\API\Http\Resources;

use App\Country;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $country = Country::find(request()->header('country_id'));
        return [

//            'patient_id' => $this->patient_id,
            'id' => $this->id,
            'first_name' =>$this->first_name,
            'last_name' =>$this->last_name,
            'type' =>$this->type,
            'version_name' =>$this->version_name,
            'country_id' =>$this->country_id,
            'country_code' =>$this->country_code,
            'mobile' =>$this->mobile,
            'email' =>$this->email,
            'verify_code' =>$this->verify_code ,
            'created_at' =>diff_for_humans($this->created_at) ,
            'delivery_type' => optional($country)->is_delivery_on_time ? 'on_time' : 'times',
            'note' => 'ملاحظة تطبيق جينا مرحبا بكم',
            'delivery_note' => optional($country)->is_delivery_on_time?trans('lang.delivery_on_time_note',['attribute'=> optional($country)->delivery_time]):null,
            'delivery_time' => optional($country)->is_delivery_on_time?optional($country)->delivery_time:null,


        ];

    }
}
