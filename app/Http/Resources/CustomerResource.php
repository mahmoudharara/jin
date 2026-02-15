<?php

namespace App\Http\Resources;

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
        return [

//            'patient_id' => $this->patient_id,
            'id' => $this->id,
            'first_name' =>$this->first_name,
            'last_name' =>$this->last_name,
            'type' =>$this->type,
            'version_name' =>$this->version_name,
       
            'created_at' =>diff_for_humans($this->created_at) ,

        ];    }
}
