<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Lcobucci\JWT\Parser;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class Items extends BaseModel
{
    use SoftDeletes;
    protected $table = "items";
//    protected $fillable = ['id','name_ar',
//'name_tr','category_id','sub_category_id','brands_id','image','details_ar','details_tr',
//'price','discount_price','quantity','highest_quantity',
//'unit_id','feature_id','special','country_id','offer','lang','ordered',
//'ordered_offer','user_id','active','unit_name_ar','unit_name_tr','increase_amount'
//,'barcode','limit_store_buy','keyword','created_at','updated_at','deleted_at',];
//
    protected $fillable = [
        'name',
        'description',
        'keyword',
        'barcode',
        'country_id',
        'user_id',
        'unit_id',
        'brands_id',
        'feature_id',
        'category_id',
        'sub_category_id',
        'quantity',
        'limit_store_buy',
        'highest_quantity',
        'price',
        'discount_price',
        'active',
        'ordered',
        'image',
        'unit',
        'special',
        'offer',
        'lang',
        'ordered_offer',
        'increase_amount',
        'has_note',
        'hint_note',
        'image_link',

    ];

    public static $translatedAttributes = [
        'name',
        'description',
//        'keyword',
        'unit',
    ];
    //
    protected $with = ['category', ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'unit' => 'array',
        'keyword' => 'array',
    ];

    public function features_data()
    {
        return $this->belongsTo('App\Features','feature_id','id');
    }
    public function brand()
    {
        return $this->belongsTo(Brands::class,'brands_id','id');
    }

    public function units_data()
    {
        return $this->belongsTo('App\Units','unit_id','id');
    }
    public function category()
    {
        return $this->belongsTo('App\Category','category_id');
//            ->where('category_id','>=',3);
    }

    public function itemFavorites()
    {
        return $this->hasMany(CustomerFavorite::class, 'item_id');
    }

    public function SalesData()
    {
        return $this->hasMany('App\OrderItems','item_id','id');
    }

    public function getSalesAttribute()
    {
        return $this->hasMany(OrderItems::class, 'item_id')->sum('quantity') ;
    }
    public function ItemsPrice()
    {
        return $this->hasMany(ItemsPrice::class, 'item_id');
    }
    public function sulalaItem(){
        return $this->hasOne(SulalaItem::class,'barcode','barcode');
    }

    public function StoreItemTransactions()
    {
        return $this->hasMany(StoreItemTransactions::class, 'item_id' ,'id');
    }
    public function storeItem()
    {
        return $this->hasOne(StoreItem::class, 'item_id' ,'id');
    }
    public function market()
    {
        return $this->hasMany(Market::class, 'item_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

public function scopeSearch($q, Request $request)
{
    $query = $request->get('query');
    $searchKey = $query['generalSearch'] ?? '';
    $Category_active = $query['Category_active'] ?? '';

    if ($searchKey) {
        $q->Where('name_ar', 'like', '%' . $searchKey . '%')
       ->orWhere('name_tr', 'like', '%' . $searchKey . '%');
    }


    if ($Category_active!= null) {

        $q->where('active' ,$Category_active );


    }
    return $q;

}

public function scopeSearchApi($q, Request $request)
{
    $lang = $request->header('Accept-Language') ?? 'ar';
    $country_id = $request->header('country_id')  ;


    if ($country_id)
        $q = $q->where('country_id',$country_id);

     $q->where(function ($inner)use ($request,$lang){
        $inner->where('name->'.$lang.'','like','%' . $request->key . '%')
            ->orWhere('keyword', 'like','%' . $request->key . '%');
    });


    return $q;

}
public function scopeActive($q)
{
    return $q->where('active', 1);

}

public function getPricesingDataItemAttribute(){

// $location=Locations::find(request()->location_id);
   if (request()->branch_id_arp && request()->erp_items) {
       $erp_item = collect(request()->erp_items)->where('Barcode' , $this->barcode)->first();

       if ($erp_item){
       return[
             'price'=>$erp_item['CostPrice'],
             'discount_price'=>0,
             'amount'=>$erp_item['Qty'],
         ];
//
       }
  }
//   if (true) {
//
//    $item=null;
//    if (!request()->sulala_items)
//        $item=SulalaItem::where('barcode',$this->barcode)->first();
//    else
//        $item= collect(request()->sulala_items)->where('barcode',$this->barcode)->first();
//        if ($item){
//            return[
//                'price'=>$item['price']??0,
//                'discount_price'=>0,
//                'amount'=>$item['quantity'] ??0  ,
//            ];
//
//        }
//
//  }
    $price = $this->price;
    $discount_price = $this->discount_price;
    $amount = $this->quantity;

    $ItemsPrice = ItemsPrice::where('item_id', $this->id)->where('location_id', request()->location_id)->first();
    if ($ItemsPrice) {
        $price = $ItemsPrice['price'];
        $discount_price = $ItemsPrice['discount_price'];
    }
    $storeItem = StoreItem::where('item_id', $this['id'])->where('location_id', request()->location_id)->first();
    $amount = $storeItem ? $storeItem->amount : $amount;



    return[
        'price'=>$price,
        'discount_price'=>$discount_price,
        'amount'=>$amount,
    ];






}

}
