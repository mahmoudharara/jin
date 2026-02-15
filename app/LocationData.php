<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocationData extends BaseModel
{
    use SoftDeletes;
    

    protected $dates = ['deleted_at'];
    protected $table = "location_data";
    protected $fillable = ['',
];


}
