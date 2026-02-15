<?php

namespace App;

use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends BaseModel
{
    use SoftDeletes;

    /**
     * model columns
     *
     * @author WeSSaM
     * @var array
     */
    protected $fillable = [
        'name',
        'has_offer',
        'discount',
        'offer_name',
        'description',
        'country_id',
        'image'
    ];
    protected $casts = [
        'name' => 'array',
        'description' => 'array',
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
            'text' => 'group.image',
            'value' => 'image_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'group.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'actions',
            'value' => 'actions',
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


    /**
     * list's actions
     * @const
     * @author WeSSaM
     */
    public static $actions = [
        [
            'key' => 'edit',
            'color' => 'success',
            'route' => 'products_group.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'products',
            'color' => 'warning',
            'icon' => 'far fa-list-alt'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'icon' => 'mdi-delete',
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
        'description'
    ];


    /**
     * return products of this group
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     * @author WeSSaM
     */
    public function items()
    {
        return $this->belongsToMany(Items::class, 'group_items', 'group_id', 'item_id', 'id', 'id')->where('active',1);
    }


}
