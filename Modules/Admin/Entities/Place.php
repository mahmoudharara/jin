<?php

namespace Modules\Admin\Entities;

use App\CategoryOrdered;
use App\Country;
use App\Locations;
use App\LocationsWorkTime;
use App\TimeWorkingDaily;

class Place extends Locations
{


    protected $casts = [
        'name' => 'array','working_hours'=>'array','close_text'=>'array'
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
            'text' => 'location.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'close_time',
            'value' => 'close_time'
        ],
        [
            'text' => 'type',
            'value' => 'type'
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
            'key' => 'working_time',
            'color' => 'warning',
            'icon' => 'fa fa-calendar fa-fw',
        ],
        [
            'key' => 'delivery',
            'color' => 'primary',
            'icon' => 'fa fa-list fa-fw'
        ],
        [
            'key' => 'location',
            'color' => 'secondary',
            'icon' => 'fa fa-map-marker-alt fa-fw'
        ],
        [
            'key' => 'edit',
            'color' => 'success',
            'route' => 'place.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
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

    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
        'name','close_text'
    ];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function ordering()
    {
        return $this->hasMany(CategoryOrdered::class, 'location_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function workingTimes()
    {
//        return $this->hasMany(LocationsWorkTime::class, 'location_id', 'id');
        return $this->hasMany(TimeWorkingDaily::class, 'location_id', 'id')->orderBy('time_from');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function locationsWorkTimes()
    {
        return $this->hasMany(LocationsWorkTime::class, 'location_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function dailyWorkTimes()
    {
        return $this->locationsWorkTimes()->where('work_time_type', 2);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function tomorrowWorkTimes()
    {
        return $this->locationsWorkTimes()->where('work_time_type', 1);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id')->withDefault(['app_id' => 0]);
    }
}
