<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class Country extends BaseModel
{
    protected $table = "country";
    protected $fillable = [
        'name_ar',
        'name_tr',
         'is_on_time',
         'is_delivery_on_time',
         'delivery_time',
        'intro_state',
        'short_name',
        'p_currency',
        's_currency',
        'p_lang',
        's_lang',
        'app_id',
        'name',
        'currency',
        'close_data',
        'latitude',
        'longitude',
        'icon',
        'example',
        'default_language',
        'notification_text',
        'timezone'
    ];
    protected $casts = [
            'name' => 'array',
        'currency' => 'array',
        'notification_text' => 'array',


    ];
    protected $with = ['apps'];

    public function languages()
    {
        return $this->belongsToMany(Language::class);
    }

    public static $columns = [
        [
            'text' => 'country.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'country.intro_state',
            'value' => 'intro_state',
        ],
        [
            'text' => 'country.short_name',
            'value' => 'short_name',
        ],
        [
            'text' => 'country.currency',
            'value' => 'locale_currency',
        ],
        [
            'text' => 'country.app',
            'value' => 'app',
        ],

        [
            'text' => 'actions',
            'value' => 'actions',
        ]
    ];


    public static $actions = [
        [
            'key' => 'edit',
            'color' => 'success',
            'route' => 'country.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'color' => 'danger',
            'key' => 'delete',
            'icon' => 'mdi-delete'
        ],
    ];

//    public static $filters = [
//        [
//            'label' => 'Name',
//            'filter_name' => 'name',
//            'field_type' => 'input',
//            'value' => '',
//            'operand' => 'like',
//            'attributes' => [
//                'type' => 'text',
//                'placeholder' => 'Name',
//            ],
//        ],
//    ];


    public static $translatedAttributes = [
        'name',
        'currency',
        'notification_text'
    ];

    public function apps()
    {
        return $this->belongsTo('App\AppsModel', 'app_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     * @author WeSSaM
     */
    public function placesConfig()
    {
        return $this->belongsToMany(Places::class, 'country_places', 'country_id', 'place_id', 'id', 'id');
    }

    public function places()
    {
        return $this->hasMany('App\CountryPlaces', 'country_id', 'id');
    }
    public function sliders()
    {
        return $this->hasMany(Sliders::class, 'country_id', 'id');
    }

    public function appConfig()
    {
        return $this->belongsTo('App\AppConfig', 'id', 'country_id');
    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';


        if ($searchKey) {
            $q->Where('name_ar', 'like', '%' . $searchKey . '%')->
            orWhere('name_tr', 'like', '%' . $searchKey . '%');

        }


        return $q;

    }

    public function locations()
    {
        return $this->hasMany(Locations::class, 'country_id' ,'id');
    }
}
