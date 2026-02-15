<?php

namespace App;

class CountryPlaces extends BaseModel
{
    //
    protected $table = 'country_places';
    protected $fillable = [
        'country_id',
        'place_id',
    ];

    public function place()
    {
        return $this->belongsTo(Places::class, 'place_id');
    }
}
