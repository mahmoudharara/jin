<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CustomerNotification extends BaseModel
{
    protected $table = "customer_notification";

    protected $fillable = ['id','customer_id','data'
,'read_at','created_at','updated_at',];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
