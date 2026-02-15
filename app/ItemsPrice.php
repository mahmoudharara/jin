<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Lcobucci\JWT\Parser;

class ItemsPrice extends BaseModel
{
    protected $table = "items_price";
    protected $fillable = ['id','item_id','location_id'
    ,'price','discount_price','created_at','updated_at',];

    public function location()
    {
        return $this->belongsTo(Locations::class,'location_id');
    }

  public function storeItem()
    {
        return $this->belongsTo(StoreItem::class, 'item_id','item_id' )->where('location_id',$this->location_id);
    }


}
