<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppsCountry extends BaseModel
{
    //
    protected $table = "apps_country";
    protected $fillable = ['id','apps_id','country_id','created_at','updated_at',
];

    protected $appends = ['country' ];

    public function getCountryAttribute()
    {
        return $this->belongsTo(Country::class ,'country_id' )->select('id','short_name','p_currency','s_currency','p_lang','s_lang')->first();

    }

    public function countries()
    {
        return $this->belongsTo('App\Country','country_id','id');
    }



}
