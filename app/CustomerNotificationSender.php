<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Lcobucci\JWT\Parser;


class CustomerNotificationSender extends BaseModel
{
    

    protected $table = "customer_notification_sender";
//    protected $guard_name = 'admin';
    protected $fillable = ['device_token', 'data','title','body','link','type','url','device','category_id','item_id','position','ids','data_base'];









}
