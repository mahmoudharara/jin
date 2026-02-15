<?php

namespace App;

use Illuminate\Database\Eloquent\Model;



class Market extends BaseModel
{

    protected $table = "market";
    protected $fillable = ['item_id','category_id','sub_category_id','ordered'];
    protected $with = ['item'];
    public function item()
    {
        return $this->belongsTo('App\Items','item_id');
//            ->where('category_id','>=',3);
    }

    public function itemMarket()
    {
        return $this->belongsTo('App\Items','item_id','id');
    }
    public function storeItemTransactions()
    {
        return $this->hasOne('App\StoreItemTransactions', 'item_id','item_id');
    }

    public function storeItem()
    {

        return $this->hasOne(StoreItem::class, 'item_id','item_id') ;
    }


    public function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    public function sub_category()
    {
        return $this->belongsTo(SubCategory::class,'sub_category_id');
    }





}
