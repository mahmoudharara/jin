<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class AppsModel extends BaseModel
{
    //
    protected $table = "apps";

    protected $fillable = [
        'name',
        'code',
        'image',
        'notification_text',
        'print_image',
        'active',
        'close_data',
        'location_times',
    ];

    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
        'notification_text'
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
            'text' => 'app.image',
            'value' => 'image_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'app.name',
            'value' => 'name',
        ],
        [
            'text' => 'code',
            'value' => 'code',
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
            'route' => 'app.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'icon' => 'mdi-delete',
        ],
    ];

    /**
     * set image attribute if new value is not null
     *
     * @param $value
     * @author WeSSaM
     */
    public function setImageAttribute($value)
    {
        if (isset($value))
            $this->attributes['image'] = $value;
    }

    /**
     * set image attribute if new value is not null
     *
     * @param $value
     * @author WeSSaM
     */
    public function setPrintImageAttribute($value)
    {
        if (isset($value))
            $this->attributes['print_image'] = $value;
    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';
        $Category_active = $query['Category_active'] ?? '';

        if ($searchKey) {
            $q->Where('name', 'like', '%' . $searchKey . '%');
        }


        if ($Category_active != null) {

            $q->where('active', $Category_active);


        }
        return $q;

    }

    public function countries()
    {
        return $this->hasMany('App\AppsCountry', 'apps_id', 'id');
    }

    public function sliders()
    {
        return $this->hasMany('App\AppsSlider', 'apps_id', 'id')->where('active', 1);
    }
}
