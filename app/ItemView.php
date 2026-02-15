<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ItemView extends BaseModel
{
    protected $table='items_view';

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'unit' => 'array',

    ];

    public static $translatedAttributes = [
        'name',
        'description',
        'unit',
    ];

    public function scopeSearchApi($q, Request $request)
    {
        $lang = $request->header('Accept-Language') ?? 'ar';
        $country_id = $request->header('country_id')  ;


//    if ($country_id)
//        $q = $q->where('country_id',$country_id);
        $q->where('name->'.$lang.'','like','%' . $request->key . '%');



        return $q;

    }
    public function scopeActive($q)
    {
        return $q->where('active', 1);
    }
}
