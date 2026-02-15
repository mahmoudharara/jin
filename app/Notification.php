<?php

namespace App;

use App\Notifications\NewCustomer;
use App\Notifications\NewOrders;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Lcobucci\JWT\Parser;


class Notification extends BaseModel
{


    protected $table = "notifications";
    protected $fillable = ['id','type','notifiable_id','notifiable_type','data','read_at',

    ];







}
