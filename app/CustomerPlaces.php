<?php

namespace App;

class CustomerPlaces extends BaseModel
{

    protected $table = 'customer_places';


    protected $fillable = [
        'customer_id',
        'place_id',
        'address_id',
        'details'
    ];


    public function getCustomerIdAttribute()
    {
        return (string)$this->attributes['customer_id'];

    }

    public function getPlaceIdAttribute()
    {
        return (string)$this->attributes['place_id'];

    }

    public function getAddressIdAttribute()
    {
        return (string)$this->attributes['address_id'];

    }

    public function place()
    {
        return $this->belongsTo(Places::class, 'place_id');

    }


}
