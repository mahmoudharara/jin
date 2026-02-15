<?php

namespace Modules\Admin\Entities;

class PreviousOrder extends BasicOrder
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
            'width' => '15%'
        ],
        [
            'text' => 'customer_mobile',
            'value' => 'customer_mobile',
        ],
        [
            'text' => 'order_date',
            'value' => 'order_date'
        ],
        [
            'text' => 'order_time',
            'value' => 'order_time'
        ],
        [
            'text' => 'delivery_address',
            'value' => 'delivery_address',
            'width' => '20%'
        ],
        [
            'text' => 'total',
            'value' => 'total'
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
            'key' => 'view',
            'color' => 'warning',
            'icon' => 'far fa-eye'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'route' => 'order.delete',
            'icon' => 'mdi-delete',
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
        ],
        [
            'key' => 'send',
            'icon' => 'fas fa-paper-plane',
            'color' => 'success'
        ]
    ];
    /**
     * front-end filters
     *
     * @author WeSSaM
     * @var array
     */
    public static $filters = [
        [
            'label' => 'Name',
            'filter_name' => 'name',
            'field_type' => 'input',
            'value' => '',
            'operand' => 'like',
            'attributes' => [
                'type' => 'text',
                'placeholder' => 'Name',
            ],
        ],
    ];


}
