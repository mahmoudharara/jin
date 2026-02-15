<?php

namespace App;

class CustomerAddresses extends BaseModel
{
    protected $table = "customer_addresses";
    protected $fillable = [
        'customer_id',
        'name',
        'latitude',
        'longitude',
        'compound_name',
        'apartment_number',
        'floor_number',
        'other_details',
//        'country_id',
        'icon',
        'status',
        'location_id'
    ];

//    protected $with = ['location'];

    public function getNameAttribute()
    {


        if ($this->attributes['name'] == 'البيت' || $this->attributes['name'] == 'home' || $this->attributes['name'] == 'ev')
            return trans('api_text.home');

        if ($this->attributes['name'] == 'العمل' || $this->attributes['name'] == 'is' || $this->attributes['name'] == 'work')
            return trans('api_text.work');


        return $this->attributes['name'];

    }

    public function getStatusAttribute()
    {
        return isset($this->attributes['status'] )? (string)$this->attributes['status'] : 0 ;

    }

    public function getLocationIdAttribute()
    {
        return (string)$this->attributes['location_id'];

    }

    public function getFullAddress()
    {
        $full_address = '';
        $count = count($this->Places);
        if ($count){
            foreach ($this->Places as  $key =>$place){

                $full_address .= $place->details ?? ''  ;
                if ($count-1 != $key) $full_address .= "-";
            }
        }

        return $full_address;
    }

        public function location()
    {
        return $this->belongsTo('App\Locations', 'location_id');
    }

    public function Customer()
    {
        return $this->belongsTo('App\Customer', 'customer_id');
    }

    public function Customer_fillter()
    {
        return $this->belongsTo('App\Customer', 'customer_id')->where('country_id', auth()->user()->current_country);
    }

    public function Places()
    {
        return $this->hasMany('App\CustomerPlaces', 'address_id', 'id');
    }

}
