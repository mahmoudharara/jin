<?php

namespace App;

use Illuminate\Http\Request;

class TimeWorkingDaily extends BaseModel
{
    protected $table = "working_time_daily";
    protected $fillable = ['id', 'time_from', 'time_to', 'active', 'ordered', 'created_at', 'updated_at', 'type', 'country_id','location_id'];

    protected $appends = ['time'];

    /**
     * @author WeSSaM
     * @return string
     */
    public function getTimeAttribute()
    {

        return format_time($this->time_from) . '-' . format_time($this->time_to);
    }
    public function scopeActive($q)
    {
        $q->where('active',1);
        return $q;

    }
    public function scopeType($q,Request $request)
    {

        if (isset($request->type) && $request->type == 1 )
        $q->whereIn('type', ['1', '3']);

        if (isset($request->type) && $request->type == 2)
        $q->whereIn('type', ['2', '3']);
        return $q;

    }

}
