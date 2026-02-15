<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{


    protected $table = "promo_code";
    protected $fillable = [
        'id'
        , 'codetext'
        , 'type'
        , 'discount'
        , 'date_from'
        , 'date_to'
        , 'active'
        , 'status'
        , 'type'
        , 'once'

    ];

    public function getTypeAttribute()
    {
        return (string)$this->attributes['type'] ;

    }

    public function getDiscountAttribute()
    {
        return (string)$this->attributes['discount'] ;

    }
}
