<?php

namespace Modules\Admin\Entities;


class TomorrowOrder extends BasicOrder
{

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
            'text' => 'customer_name',
            'value' => 'customer_name',
            'width' => '10%'
        ],
        [
            'text' => 'customer_mobile',
            'value' => 'customer_mobile',
            'width' => '10%'
        ],
        [
            'text' => 'makers',
            'value' => 'preparators',
            'component' => 'preparators',
            'width' => '10%'
        ],
        [
            'text' => 'deliveries',
            'value' => 'deliveries',
            'component' => 'deliveries',
            'width' => '13%'
        ],
        [
            'text' => 'note',
            'value' => 'order-note',
            'component' => 'order-note',
            'width' => '5%'
        ],
//        [
//            'text' => 'order_date',
//            'value' => 'order_date',
//            'width' => '10%'
//        ],
        [
            'text' => 'order_time',
            'value' => 'order_time',
            'width' => '12%'
        ],
        [
            'text' => 'delivery_status',
            'value' => 'status',
            'component' => 'order-status',
            'width' => '15%'
        ],
        [
            'text' => 'total',
            'value' => 'total',

        ],
        [
            'text' => 'actions',
            'value' => 'actions',
            'width' => '25%'
        ]
    ];

    /**
     * list's actions
     * @const
     * @author WeSSaM
     */
    public static $actions = [
        [
            'key' => 'barcode',
            'color' => 'success',
            'icon' => 'fas fa-check'
        ],
        [
            'key' => 'view',
            'color' => 'warning',
            'icon' => 'far fa-eye'
        ],
        [
            'key' => 'print',
            'color' => 'info',
            'icon' => 'fas fa-print'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'route' => 'order.delete',
            'icon' => 'mdi-delete',
        ],
    ];

}
