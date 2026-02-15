<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\SoftDeletes;

class ActiveItem extends Item
{
    use SoftDeletes;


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
            'text' => 'item.image',
            'value' => 'image_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'item.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'barcode',
            'value' => 'barcode',
        ],
        [
            'text' => 'price',
            'value' => 'price',
        ],
        [
            'text' => 'quantity',
            'value' => 'quantity',
        ],

    ];

    /**
     * list's actions group
     * @const
     * @author WeSSaM
     */
    public static $actionsGroup = [
        [
            'key' => 'add_products',
            'icon' => 'fas fa-plus',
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
        [
            'label' => 'barcode',
            'filter_name' => 'barcode',
            'field_type' => 'input',
            'value' => '',
            'operand' => 'like',
            'attributes' => [
                'type' => 'text',
                'placeholder' => 'barcode',
            ],
        ],
    ];
}
