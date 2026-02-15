<?php

namespace Modules\Admin\Entities;

use App\Orders;

class BasicOrder extends Orders
{

    protected $table = "orders";


//    protected $appends = [];

//    protected $casts = [
//        'data' => 'array'
//    ];


    /**
     * calculate total amount of order items and save it into orders table
     *
     * @return $this
     * @author WeSSaM
     */
    public function setTotalCalculations()
    {
        $this->total_before = number_format((float)$this->hasMany('App\OrderItems', 'order_id', 'id')->sum('total_price'), 2);
        $this->save();
        return $this;
    }

//    public function getTotalAmount

//    public function getTotalBeforeAttribute()
//    {
//        return $this->attributes['total_before'];
////        return number_format((float)$this->hasMany('App\OrderItems', 'order_id', 'id')->sum('total_price'), 2);
//    }
//
//    public function getTotalAttribute()
//    {
//        return $this->attributes['total'];
////        return number_format((float)$this->hasMany('App\OrderItems', 'order_id', 'id')->sum('total_price'), 2) - number_format($this->attributes['discount'], 2);
//    }
//
//    public function getTotalAfterAttribute()
//    {
//        return $this->attributes['total'];
////        return $this->total_before;
////        return number_format((float)(number_format((float)$this->hasMany('App\OrderItems', 'order_id', 'id')->sum('total_price'), 2) - number_format($this->attributes['discount'], 2)) + number_format($this->attributes['delivery_price'], 2), 2, '.', '');
//    }


    public function customer_data()
    {
        return $this->belongsTo('App\Customer', 'customer_id', 'id')->withTrashed();
    }

    public function addresses()
    {
        return $this->belongsTo('App\CustomerAddresses', 'location_id', 'id');
    }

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
            'text' => 'category.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'category.sub_categories',
            'value' => 'sub_categories'
        ],
        [
            'text' => 'activate',
            'value' => 'active'
        ],
        [
            'text' => 'actions',
            'value' => 'actions',
        ]
    ];

    /**
     * list's actions
     * @const
     * @author WeSSaM
     */
    public static $actions = [
        [
            'key' => 'edit',
            'color' => 'success',
            'route' => 'item.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'icon' => 'mdi-delete',
            'route' => 'order.delete',
        ],
    ];


    /**
     * list's actions group
     * @const
     * @author WeSSaM
     */
    public static $actionsGroup = [
        [
            'key' => 'delete',
            'icon' => 'fas fa-trash-alt',
            'color' => 'danger'
        ]
    ];
    /**
     * front-end filters
     *
     * @author WeSSaM
     * @var array
     */
    public static $filters = [
//        [
//            'label' => 'delivery_status',
//            'filter_name' => 'delivery_status',
//            'field_type' => 'cselect',
//            'value' => '',
//            'operand' => 'like',
//            'attributes' => [
//                'placeholder' => 'delivery_status',
//                'value-field' => 'id',
//                'text-field' => 'text',
//                'field_text' => 'text',
//                'field_value' => 'id',
//                'options' => [
//                    [
//                        'id' => 0,
//                        'text' => 'orders_remaining'
//                    ],
//                    [
//                        'id' => 1,
//                        'text' => 'orders_in_progress'
//                    ],
//                    [
//                        'id' => 2,
//                        'text' => 'orders_in_delivered'
//                    ],
//                    [
//                        'id' => 3,
//                        'text' => 'orders_delivered'
//                    ],
//
//                ]
//            ],
//
//        ],
//        [
//            'label' => 'places',
//            'filter_name' => 'location_id',
//            'field_type' => 'cselect',
//            'json' => [
//                'key' => 'data->location->id'
//            ],
//            'value' => '',
//            'operand' => '=',
//            'attributes' => [
//                'type' => '=',
//                'placeholder' => 'order_time',
//                'end_point' => [
//                    'route' => 'location.index',
//                    'params' => [
//                        'no_pagination' => true
//                    ]
//                ],
//                'filter_options' => [
//                    [
//                        'key' => 'order_time_id',
//                        'condition' => '{this}.value === {object}.id'
//                    ]
//                ],
//                'field_text' => 'locale_name',
//                'field_value' => 'id'
//            ],
//
//        ],
//        [
//            'label' => 'order_time',
//            'filter_name' => 'order_time_id',
//            'field_type' => 'cselect',
//            'value' => '',
//            'operand' => '=',
//            'json' => [
//                'key' => 'data->time->id'
//            ],
//            'has_filtered_options' => true,
//            'attributes' => [
//                'type' => '=',
//                'placeholder' => 'order_time',
//                'end_point' => [
//                    'route' => 'work_time.index',
//                    'params' => [
//                        'no_pagination' => true
//                    ]
//                ],
//                'field_text' => 'work_time',
//                'field_value' => 'work_time_id'
//            ],
//
//        ],

    ];

    /**
     *  scope filter by delivery status
     *
     * @param $q
     * @param $status
     * @return mixed
     * @author WeSSaM
     */
    public function scopeDeliveryStatus($q, $status)
    {
        return $q->where('delivery_status', $status);
    }


    /**
     *  scope filter by delivery status
     *
     * @param $q
     * @return mixed
     * @author WeSSaM
     */
    public function scopeRemaining($q)
    {
        return $q->deliveryStatus(0);
    }

    /**
     *  scope filter by delivery status
     *
     * @param $q
     * @return mixed
     * @author WeSSaM
     */
    public function scopeInProgress($q)
    {
        return $q->deliveryStatus(1);
    }

    /**
     *  scope filter by delivery status
     *
     * @param $q
     * @return mixed
     * @author WeSSaM
     */
    public function scopeInDelivered($q)
    {
        return $q->deliveryStatus(2);
    }

    /**
     *  scope filter by delivery status
     *
     * @param $q
     * @return mixed
     * @author WeSSaM
     */
    public function scopeDelivered($q)
    {
        return $q->deliveryStatus(3);
    }


}
