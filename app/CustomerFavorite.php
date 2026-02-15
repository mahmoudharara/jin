<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerFavorite extends BaseModel
{
    protected $table = "customer_favorite";
    protected $fillable = [
        'customer_id','item_id','id','created_at','updated_at',
    ];
    //

    public function customer()
    {
        return $this->belongsTo('App\Customer','customer_id');
    }


    public function item()
    {
        return $this->belongsTo(Items::class,'item_id')->where('active',1);
    }
}
