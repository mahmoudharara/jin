<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NewOrder extends BaseModel
{
    //use SoftDeletes;

    //protected $dates = ['deleted_at'];
    protected $table = "new_order";
    protected $fillable = ['id','customer_id','order_date','order_time_id','location_id',
    'promotext','total_before','discount','total','payment','data','status','customers_data',
    'deleted_at','created_at','updated_at',
];




    public function customer_data()
    {
        return $this->belongsTo('App\Customer','customer_id','id')->withTrashed();
    }

    public function location_data()
    {
        return $this->belongsTo('App\CustomerAddresses','location_id','id');
    }

    public function time_data()
    {
        return $this->belongsTo('App\TimeWorking','order_time_id','id');
    }

    public function Items_data()
    {
        return $this->hasMany('App\NewOrderItems','order_id','id');
    }

    //
}
