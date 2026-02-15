<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class transactions extends BaseModel
{
    protected $table = "transactions";
    protected $fillable = ['id','name_ar','name_tr','type','created_at','updated_at','name'
];
    public static $translatedAttributes = [
        'name'
    ];

}
