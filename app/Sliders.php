<?php

namespace App;

class Sliders extends BaseModel
{
    protected $table = "sliders";
    protected $fillable = [
        'id',
        'text_ar',
        'text_tr',
        'image_ar',
        'image_tr',
        'country_id',
        'active',
        'user_id',
        'text',
        'image',
    ];


    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
        'text',
        'image',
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

    /**
     * @var array
     */
    protected $casts = [
        'text' => 'array',
        'image' => 'array',
    ];
    public static $columns = [
        [
            'text' => 'slidersoffer.image',
            'value' => 'image_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'text',
            'value' => 'locale_text',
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
            'route' => 'slider.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'route' => 'slider.delete',
            'icon' => 'mdi-delete',
        ],
    ];

    /**
     * set image attribute
     *
     * @param $value
     * @author WeSSaM
     */
    public function setImageAttribute($value)
    {
        $oldImage = json_decode(@$this->attributes['image']);
        $newImage = json_decode($value);
        $array = [];
        foreach (locales() as $locale => $item) {
            $array[$locale] = ($newImage->$locale) ? $newImage->$locale : (string) @$oldImage->$locale;
        }
        $this->attributes['image'] = json_encode($array);
    }

}
