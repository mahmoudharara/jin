<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Modules\API\Http\Resources\WorkingTimeResource;

class Locations extends BaseModel
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $table = "locations";
    protected $fillable = ['id', 'name_ar', 'name_tr', 'country_id', 'parent_id', 'active', 'working_times', 'user_id', 'lang'
        , 'payment_method', 'is_work_time_today', 'is_work_time', 'delivery_price',
        'delivery_price_after', 'json_prices', 'close_time', 'store_status', 'token', 'chat_id',
        'created_at', 'updated_at', 'deleted_at', 'name', 'minimum','connect_with_arp',
        'branch_id_arp','is_determine_working_hours','close_text','working_hours','connect_with_sulala_moll','error_coefficient'
    ];
    protected $with = ['works_time'];
    /**
     * @var array
     */
    protected $casts = [
        'name' => 'array','working_hours'=>'array'
    ];
    /**
     * @var array
     */
    public static $translatedAttributes = [
        'name'
    ];

    public function location_data()
    {
        return $this->hasMany('App\LocationData', 'location_id', 'id');
    }

    public function works_time()
    {
        return $this->hasMany(LocationsWorkTime::class, 'location_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(Locations::class);
    }

    public function storeItems()
    {
        return $this->hasMany(StoreItem::class, 'location_id');
    }

    public function isFullOrderToday(Request $request)
    {

        $request['type'] = Orders::ORDER_TODAY;
         return collect(WorkingTimeResource::collection($this->works_time->where('work_time_type', Orders::ORDER_TODAY)))->where('is_full', false)->where('status', true)->count() ?  false : true;

//        return collect(WorkingTimeResource::collection($this->works_time->where('work_time_type', Orders::ORDER_TODAY)))->where('is_full', true)->where('status', true) ? true : false;

    }

    public function isFullOrderTomorrow(Request $request)

    {
        $request['type'] = Orders::ORDER_TOMORROW;

        return collect(WorkingTimeResource::collection($this->works_time->where('work_time_type', Orders::ORDER_TOMORROW)))->where('is_full', false)->where('status', true)->count() ?  false : true;

//        return collect(WorkingTimeResource::collection($this->works_time->where('work_time_type', Orders::ORDER_TOMORROW)))->where('is_full', true)->where('status', true) ? true : false;

    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';
        if ($searchKey) {
            $q->where('name_ar', 'like', '%' . $searchKey . '%');
        }
        return $q;
    }

    public function scopeActive($q)
    {
        $q->where('active', 1);
        return $q;

    }

    public function calculateDeliveryPrice($value)
    {
        $delivery_price = $this->attributes['delivery_price'];

        if (!is_null($this->attributes['delivery_price_after']))
            $delivery_price = $this->attributes['delivery_price_after'];


        $prices = json_decode($this->attributes['json_prices']);
        if ($prices)
            foreach ($prices as $price) {
                if (isset($price->status) && $value < $price->status) {
                    $delivery_price = $price->price;
                    if (!is_null($price->price_after))
                        $delivery_price = $price->price_after;

                    break;
                }
            }

        return $delivery_price;
    }

    /**
     * @author WeSSaM
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function storeItemTransactions()
    {
        return $this->hasMany(StoreItemTransactions::class,'location_id','id');
    }
    public function getIsOpenAttribute(){
        if (!$this->is_determine_working_hours|| $this->is_determine_working_hours && !$this->working_hours )
            return true;
      return time() >= strtotime($this->working_hours['from']) &&  time() <= strtotime($this->working_hours['to']) ;
    }
    public function getDeliveryDayAttribute(){

       if ( time() <= strtotime($this->working_hours['from']) )
            return trans('lang.today_delivery_day',['attribute'=>$this->working_hours['from']]);
        else
            return  trans('lang.tomorrow_delivery_day',['attribute'=>$this->working_hours['from']]);
    }
}
