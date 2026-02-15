<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppsSlider extends BaseModel
{
    //
    protected $table = "apps_slider";
    protected $fillable = ['id','apps_id','p_image','s_image','active','created_at','updated_at',
];

}
