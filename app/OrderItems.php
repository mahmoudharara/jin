<?php

namespace App;

use App\Items;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;


class OrderItems extends BaseModel
{
    use SoftDeletes;
    protected $table = "order_items";

    protected $fillable = [
        'order_id',
        'item_id',
        'quantity',
        'total_price',
        'order_date',
        'data',
        'deleted_at',
        'is_fetched',
        'note',
    ];

    /**
     * front-end table's columns
     *
     * this columns will be shown in the
     * front-end's table
     * @author WeSSaM
     * @var array
     *
     */
    public static $columns = [
        [
            'text' => 'order_no',
            'value' => 'order_id',
        ],
        [
            'text' => 'customer_name',
            'value' => 'customer_name'
        ],
        [
            'text' => 'quantity',
            'value' => 'quantity'
        ],
        [
            'text' => 'total_price',
            'value' => 'total_price'
        ],
        [
            'text' => 'order_date',
            'value' => 'diff_order_created_at'
        ],
    ];

    public function order()
    {
        return $this->belongsTo('App\Orders', 'order_id', 'id');
    }

    public function Items()
    {
        return $this->belongsTo('App\Items', 'item_id');
    }

    public function item()
    {
        return $this->belongsTo('App\Items', 'item_id');
    }

    public function scopeSearch($q, Request $request)
    {

        if ($request->date_from)
            $q->whereDate('created_at', '>' ,$request->date_from ) ;

        if ($request->date_to)
            $q->whereDate('created_at' , '<' ,$request->date_to ) ;


        return $q;
    }

}
