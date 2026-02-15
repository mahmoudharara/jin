<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class Orders extends BaseModel
{
    use SoftDeletes;

    //protected $dates = ['deleted_at'];
    protected $table = "orders";
    protected $appends = ['total_before', 'total', 'total_after'];
    protected $fillable = ['customer_id', 'order_date', 'order_time_id',
        'order_type', 'location_id', 'id_promo', 'promotext', 'total_before', 'total'
        , 'discount', 'payment', 'status', 'delivery_status', 'note', 'delivery_id', 'delivery_price', 'data',
       'timezone','estimated_delivery_time', 'delivery_time', 'delivery_time_type', 'maker_id', 'delivery_notes', 'delivery_amount', 'delivery_type', 'total_after'];
//    protected $searchable = ['id', 'order_date', 'status', 'delivery_type'];

    protected $with = ['customer_data', 'location_data'];

    const ORDER_TOMORROW = 1;
    const ORDER_TODAY = 2;
    const ORDER_STATUS_NEW = 0;
    const ORDER_STATUS_PREPARE = 1;
    const ORDER_STATUS_IN_PROGRESS = 2;
    const ORDER_STATUS_DELIVERED = 3;

    public function getCustomerNameAttribute()
    {
        return $this->customer_details->first_name . ' ' . $this->customer_details->last_name;
    }

    public function getDeliveryStatusName()
    {
        $delivery_status_name = '';
        switch ($this->attributes['delivery_status'] ?? 0) {
            case 0:
                $delivery_status_name = trans('api_text.new_order');
                break;
            case 1:
                $delivery_status_name = trans('api_text.prepare_order');
                break;
            case 2:
                $delivery_status_name = trans('api_text.in_progress_order');
                break;
            default:
                $delivery_status_name = trans('api_text.delivered_order');

        }
        return $delivery_status_name;
    }
    public function getDeliveryStatusKeyAttribute()
    {
        $delivery_status_name = '';
        switch ($this->attributes['delivery_status'] ?? 0) {
            case 0:
                $delivery_status_name = 'new_order';
                break;
            case 1:
                $delivery_status_name = 'prepare_order';
                break;
            case 2:
                $delivery_status_name ='in_progress_order';
                break;
            default:
                $delivery_status_name = 'delivered_order';

        }
        return $delivery_status_name;
    }

    public function getPaymentMethodName()
    {
        $payment_method_name = '';
        switch ($this->attributes['payment'] ?? 1) {
            case 1:
                $payment_method_name = trans('api_text.cash');
                break;
            default:
                $payment_method_name = trans('api_text.credit_card');

        }
        return $payment_method_name;
    }

    public function customer_details()
    {
        return $this->belongsTo('App\Customer', 'customer_id', 'id')->withDefault(['first_name' => '', 'last_name' => '']);
    }


    public function customer_data()
    {
        return $this->belongsTo('App\Customer', 'customer_id', 'id')->withTrashed();
    }

    public function promo()
    {
        return $this->belongsTo(PromoCode::class, 'id_promo', 'id');
    }

    public function transactions()
    {
        return $this->hasMany(StoreItemTransactions::class, 'order_id', 'id');
    }

    public function location_data()
    {
        return $this->belongsTo('App\CustomerAddresses', 'location_id', 'id');
    }

    public function time_data()
    {
        return $this->belongsTo('App\TimeWorking', 'order_time_id', 'id');
    }

    public function Items_data()
    {
        return $this->hasMany('App\OrderItems', 'order_id', 'id');
    }

    public function items()
    {
        return $this->hasMany('App\OrderItems', 'order_id', 'id')->orderBy('updated_at', 'desc');
    }

    public function itemsMapData($key)
    {
        return $this->items->map(function ($object, $key_object) use ($key) {
            return $object->item[$key] ? image_url($object->item[$key]) : $object->item['image_link'];
        });
    }


    public function getTotalBeforeAttribute()
    {
//        return number_format((double)$this->hasMany('App\OrderItems', 'order_id', 'id')->sum('total_price'), 2);
        return (double)$this->hasMany('App\OrderItems', 'order_id', 'id')->sum('total_price');
    }

    public function getTotalAttribute()
    {

//        return $this->total_before - number_format((double)$this->attributes['discount'] ?? (double)0, 2);
        $total = $this->total_before + (double)$this->delivery_price;
//        return ((float)number_format($total, 1) + 0);
        return $total;

    }

    public function getTotalAfterAttribute()
    {
//        return   $this->total + number_format((double)$this->attributes['delivery_price'], 2);
        return $this->total - (double)$this->discount;
    }

    public function time_data_daily()
    {
        return $this->belongsTo('App\TimeWorking', 'order_time_id', 'id');
//          if($this->attributes['order_type'] == 1 ){
//
//          }else{
//              return $this->belongsTo('App\TimeWorkingDaily','order_time_id');
//          }


    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? (string)$request->q;
        $location_id = $query['location_id'] ?? '';
        $time_id = $query['time_id'] ?? (string)$request->time_id;
        $delivery_status = $query['delivery_status'] ?? (string)$request->delivery_status;
        if ($request->name) {

            $q->whereHas('customer_data', function ($query) use ($searchKey) {
                $query->whereRaw("concat(first_name, ' ', last_name) like '%$searchKey%'")
                    ->orWhere('mobile', 'like', '%' . $searchKey . '%');
            })->orWhere('id', 'like', '%' . $searchKey . '%');
        }
        if ($location_id) {
            $q->whereHas('location_data', function ($query) use ($location_id) {
                $query->where('location_id', $location_id);
            });

        }
        if ($request->has('place_id') && $request->place_id) {
            $q->whereJsonContains('data->location->location_id', $request->place_id);
        }

        if ($time_id) {
            $locationsWorkTime = LocationsWorkTime::find($time_id);
            if ($locationsWorkTime)
                $q->where('order_time_id', $locationsWorkTime->work_time_id);

        }
        if ($delivery_status != null) {
            $q->where('delivery_status', $delivery_status);

        }


        return $q;

    }


    public function scopeSearchReport($q, Request $request)
    {


        $locations_id = $request['location_id'] ?? '';
        $time_id = $request['time_id'] ?? '';
        $delivery_status = $request['delivery_status'] ?? '';
        $from = date($request['date_from']);
        $to = date($request['date_to']);


        if (is_array($locations_id))
            $q->whereHas('location_data', function ($query) use ($locations_id) {
                $query->whereIn('location_id', $locations_id);
            });

        if ($time_id)
            $q->where('order_time_id', $time_id);

        if ($delivery_status != null)
            $q->where('delivery_status', $delivery_status);

        if ($from && $to)
            $q->whereBetween('order_date', [$from, $to]);


        return $q;

    }

    public function getDayName()
    {
        if ($this->attributes['order_type'] == 1) {
            return trans('api_text.tomorrow');

        } else {
            return trans('api_text.today');
        }
    }

    public function updateTotals()
    {

        $this->update([
            'total_before' => $this->total_before,
            'total' => $this->total,
            'total_after' => $this->total_after
        ]);
    }

    public function getDateEstimatedDeliveryTimeAttribute()
    {
        $location = optional($this->location_data)->location;

        $isOpenLocation = optional($location)->is_open;

        if ($this->delivery_time_type == 'on_time' && $isOpenLocation)
            return Carbon::createFromTimestamp(strtotime($this->created_at))->addMinutes((int)$this->delivery_time)
                ->timezone($this->timezone ?? request()->header('Timezone'))->toDateTimeString();

        elseif (!$isOpenLocation && $this->delivery_time_type == 'on_time' && time() <= strtotime(optional(optional($location)->working_hours)['from'])) {

            $date = $this->order_date . '' . optional(optional($location)->working_hours)['from'];
            return Carbon::createFromTimestamp(strtotime($date))->addMinutes((int)$this->delivery_time)
                ->timezone($this->timezone ?? request()->header('Timezone'))->toDateTimeString();
        }
        elseif (!$isOpenLocation && $this->delivery_time_type == 'on_time') {
            $date = $this->order_date . '' . optional(optional($location)->working_hours)['from'];
           return Carbon::createFromTimestamp(strtotime($date))->addDay(1)->addMinutes((int)$this->delivery_time)
                ->timezone($this->timezone ?? request()->header('Timezone'))->toDateTimeString();
        }
        else
            return null;


        }
        public function dateFormatEstimatedDeliveryTime($date){

        }




}
