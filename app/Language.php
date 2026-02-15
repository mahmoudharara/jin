<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Language extends BaseModel
{

    protected $fillable = ['id','locale','value','icon' ,'direction','created_at','updated_at'];



}
