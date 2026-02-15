<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StoreItem extends BaseModel
{
    protected $table = "store_item";
    protected $fillable = ['id','item_id','location_id','amount','created_at','updated_at',
];


    public function item()
    {
        return $this->belongsTo(Items::class, 'item_id');
    }
     public function StoreItemTransactions()
    {
        return $this->hasMany(StoreItemTransactions::class, 'item_id','item_id' )->where('location_id',$this->location_id);
    }

    public function transactions()
    {

        return $this->hasMany(StoreItemTransactions::class, 'item_id','item_id' ) ;
    }




}
