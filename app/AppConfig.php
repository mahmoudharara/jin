<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppConfig extends BaseModel
{

    protected $table = "app_config";
    protected $fillable = ['id','close_day',
'app_status','details_ar','details_tr','details_en','fb','tw','yt','wt','how_to','country_id','close_app','close_data','image',
'created_at','updated_at',];



}
