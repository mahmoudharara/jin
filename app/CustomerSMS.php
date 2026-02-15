<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CustomerSMS extends BaseModel
{
    //
    protected $table = 'customer_sms';
   
    protected $fillable = ['id','customer_id','mobile','sms_date','created_at','updated_at'];
    protected $with = ['customer_name', ];
    public function customer_name()
    {
        return $this->belongsTo('App\Customer', 'customer_id', 'id');
    }

}
