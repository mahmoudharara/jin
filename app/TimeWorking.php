<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TimeWorking extends BaseModel
{
    protected $table = "working_time";
    protected $fillable = ['id','time_from','time_to','active','ordered','created_at','updated_at',];
    //
}
