<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends BaseModel
{
    protected $fillable = [
       'user_id'
        , 'customer_id'
        , 'users'
        , 'messages'
        , 'country_id'


    ];
}
