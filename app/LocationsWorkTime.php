<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LocationsWorkTime extends BaseModel
{
    protected $table = "locations_work_time";
    protected $fillable = ['id','location_id',
'work_time_type','work_time_id','orders_number','price','created_at','updated_at',];

    public function time_data()
    {
        return $this->belongsTo(TimeWorkingDaily::class, 'work_time_id', 'id') ;
    }

    public function orders_today()
    {
        return $this->hasMany(Orders::class, 'order_time_id', 'work_time_id')->whereDate('order_date', Carbon::now())->where('order_type',Orders::ORDER_TODAY) ;
    }
    public function orders_tomorrow()
    {
        return $this->hasMany(Orders::class, 'order_time_id' , 'work_time_id')->whereDate('order_date', Carbon::now()->addDay())->where('order_type', Orders::ORDER_TOMORROW) ;
    }





    public function scopeType($q,Request $request)
    {

        if (isset($request->type))
            $q->where('work_time_type', $request->type);

        return $q;

    }
}
