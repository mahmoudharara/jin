<?php

namespace Modules\Admin\Entities;

use App\BaseModel;
use App\Brands;
use App\Features;
use App\ItemsPrice;
use App\Market;
use App\OrderItems;
use App\Units;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends BaseModel
{
    use SoftDeletes;

    protected $table = "items";

    /**
     * model columns
     *
     * @author WeSSaM
     * @var array
     */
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
        'connect_with_arp',
        'branch_id_arp',
        'has_note',
        'hint_note',
         'image_link'
    ];
//    protected $casts = [
//      'name'=>'array',
//      'description'=>'array',
//    ];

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
            'component' => 'editable-input',
            'route' => 'item.update_table'

        ],
        [
            'text' => 'highest_quantity',
            'value' => 'highest_quantity',
            'component' => 'editable-input',
            'route' => 'item.update_table'
        ],
        [
            'text' => 'price',
            'value' => 'price',
        ],

//        [
//            'text' => 'quantity',
//            'value' => 'quantity',
//        ],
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
            'key' => 'view',
            'color' => 'warning',
            'route' => 'item.show',
            'icon' => 'fas fa-eye'
        ],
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
        ],
    ];


    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'unit' => 'array',
        'keyword' => 'array',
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

//        ,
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

        [
            'label' => 'categories',
            'filter_name' => 'categories',
            'field_type' => 'cselect',
            'value' => '',
            'operand' => 'like',
            'relation' => [
                'name' => 'markets',
                'field' => 'category_id',

            ],
            'attributes' => [
                'placeholder' => 'categories',
                'value-field' => 'id',
                'text-field' => 'locale_name',
                'field_text' => 'locale_name',
                'field_value' => 'id',

                'end_point' => [
                    'route' => 'category.index',
                    'params' => [
                        'no_pagination' => true
                    ]
                ],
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
//        'keyword',
        'unit',
    ];


    /**
     * @param $value
     */
    public function setImageAttribute($value)
    {
        if (isset($value))
            $this->attributes['image'] = $value;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function markets()
    {
        return $this->hasMany(Market::class, 'item_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function prices()
    {
        return $this->hasMany(ItemsPrice::class, 'item_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItems::class, 'item_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function feature()
    {
        return $this->belongsTo(Features::class, 'feature_id', 'id')->withDefault(['locale_name' => '']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brands_id', 'id')->withDefault(['locale_name' => '']);
    }

}
