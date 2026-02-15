<?php

namespace App;

class Features extends BaseModel
{
    protected $table = "features";

    protected $fillable = [
        'name',
        'image',
        'name_ar',
        'name_tr',
        'active',
        'user_id',
        'country_id',
    ];
    //,'image_ar','image_tr'


    public static $translatedAttributes = [
        'name',

    ];
    /**
     * @var array
     */
    protected $casts = [
        'name' => 'array',

    ];
    public function getLocaleNameAttribute()
    {
        return $this->getAttributeByLocale($this->name);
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
            'text' => 'image',
            'value' => 'image_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'feature.name',
            'value' => 'locale_name',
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
            'route' => 'feature.edit',
            'icon' => 'mdi-pencil',
            'color' => 'success'
        ],
        [
            'key' => 'delete',
            'icon' => 'mdi-delete',
            'color' => 'danger'
        ],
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
