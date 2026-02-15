<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PazarLocations extends BaseModel
{
    //use SoftDeletes;

    //protected $dates = ['deleted_at'];
    protected $table = "pazar_locations";
    protected $fillable = ['id','lat','lng','user_id',
    'created_at','updated_at',
];


}
