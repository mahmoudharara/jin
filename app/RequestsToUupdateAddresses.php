<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RequestsToUupdateAddresses extends BaseModel
{
    protected $table = "requests_to_update_addresses";
    protected $fillable = ['id','customer_address_id','delivery_team_id',
    'latitude','longitude','compound_name','building_number',
    'apartment_number','floor_number',
'other_details','status','created_at','updated_at',];
    //
    public function CustomerAddresse()
    {
        return $this->belongsTo('App\CustomerAddresses','customer_address_id');

    }
}
