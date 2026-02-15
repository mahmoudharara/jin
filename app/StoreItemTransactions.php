<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StoreItemTransactions extends BaseModel
{
    protected $table = "store_item_transactions";
    protected $fillable = ['id', 'item_id', 'location_id',
        'transaction_type_id', 'amount', 'note', 'price',
        'order_id', 'created_at', 'updated_at',
    ];

    const BUY = 2;


    public static $columns = [
        [
            'text' => 'order_id',
            'value' => 'order_id',
        ],
        [
            'text' => 'amount',
            'value' => 'amount'
        ],
        [
            'text' => 'note',
            'value' => 'note'
        ],
        [
            'text' => 'price',
            'value' => 'price'
        ],
        [
            'text' => 'transaction_type',
            'value' => 'transaction_type'
        ],
        [
        'text' => 'actions',
        'value' => 'actions',
        'width' => '10%'
    ]

    ];
    public static $actions = [

        [
            'key' => 'delete',
            'color' => 'danger',
            'icon' => 'mdi-delete',
        ],
    ];


    public function transactions()
    {
        return $this->belongsTo('App\transactions', 'transaction_type_id');
    }

    public function Items()
    {
        return $this->belongsTo('App\Items', 'item_id');
    }

    public function storeItem()
    {
        return $this->belongsTo(StoreItem::class,  ['item_id', 'location_id'], ['item_id', 'location_id']);
    }


    public function Locations()
    {
        return $this->belongsTo('App\Locations', 'location_id');
    }

    public function orders()
    {
        return $this->belongsTo('App\Orders', 'order_id');
    }

    public function scopeImports($q)
    {
        return $q->whereHas('transactions', function ($query) {
            $query->where('type', 2);
        });
    }


    public function scopeExports($q)
    {
        return $q->whereHas('transactions', function ($query) {
            $query->where('type', 1);
        });
    }



}
