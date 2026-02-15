<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Brands extends BaseModel
{
    protected $table = "brands";
    //
    protected $fillable = ['id', 'name', 'image', 'name_ar', 'name_tr', 'image_ar', 'image_tr', 'country_id',
        'active', 'ordered', 'created_at', 'updated_at'];

    public static $translatedAttributes = [
        'name'
    ];

    protected $casts = [
        'name' => 'array',
    ];

    public function getLocaleNameAttribute()
    {
        return $this->getAttributeByLocale($this->name);
    }


    public static $columns = [
        [
            'text' => 'brand.image',
            'value' => 'image_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'brand.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'actions',
            'value' => 'actions',
        ]
    ];


    public static $actions = [
        [
            'key' => 'edit',
            'route' => 'brand.edit',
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
     * @param $value
     */
    public function setImageAttribute($value)
    {
        if (isset($value))
            $this->attributes['image'] = $value;
    }

    /**
     * @param $q
     * @return mixed
     * @author WeSSaM
     */
    public function scopeActive($q)
    {
       return $q->where('active', 1);
    }

    public function items()
    {
        return $this->hasMany(Items::class, 'brands_id', 'id');
    }


}
