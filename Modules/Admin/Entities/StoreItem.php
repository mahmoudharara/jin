<?php

namespace Modules\Admin\Entities;

use App\Items;

class StoreItem extends Items
{

    public static $columns = [
        [
            'text' => 'item.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'item.unit',
            'value' => 'locale_unit',
        ],
//        [
//            'text' => 'category.name',
//            'value' => 'category',
//        ],
//        [
//            'text' => 'price',
//            'value' => 'price',
//        ],
        [
            'text' => 'amount',
            'value' => 'amount',
        ],
        [
            'text' => 'actions',
            'value' => 'transactions',
            'component' => 'c-store-action'
        ]
    ];


    /**
     * list's actions group
     * @const
     * @author WeSSaM
     */
    public static $actionsGroup = [
//        [
//            'key' => 'delete',
//            'icon' => 'fas fa-trash-alt',
//            'color' => 'danger'
//        ],
//        [
//            'key' => 'send',
//            'icon' => 'fas fa-paper-plane',
//            'color' => 'success'
//        ]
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

    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
        'name',
        'description',
        'keyword',
    ];


}
