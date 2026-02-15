<?php

namespace App;

class Units extends BaseModel
{
    protected $table = "units";
    protected $fillable = ['id', 'name_ar', 'name_tr', 'highest_quantity', 'amount_increase',
        'active', 'user_id', 'created_at', 'updated_at',];


    //
}
