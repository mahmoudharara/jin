<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class Category extends BaseModel
{
    protected $table = "category";

    protected $casts = [
        'name' => 'array',
    ];

    /**
     * model columns
     *
     * @author WeSSaM
     * @var array
     */
    protected $fillable = ['id',
        'name'
        , 'name_ar'
        , 'name_tr'
        , 'image_ar'
        , 'image_tr'
        , 'image_sm_ar'
        , 'image_sm_tr', 'country_id', 'p_image', 's_image', 'p_image_sm', 's_image_sm', 'ordered_delivery',
        'image_small',
        'image_large'
        , 'ordered_delivery', 'type', 'lang', 'active', 'ordered', 'created_at', 'updated_at'];
    protected $with = ['Sub_category_data'];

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
            'value' => 'image_large_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'category.name',
            'value' => 'locale_name',
        ],
        [
            'text' => 'category.sub_categories',
            'value' => 'sub_categories'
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
            'route' => 'category.edit',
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
        'name'
    ];

    /**
     * @return mixed
     * @author WeSSaM
     */
    public function getLocaleNameAttribute()
    {
        return $this->getAttributeByLocale($this->name);
    }

    public function Sub_category_data()
    {
//        ->has('items')
        return $this->hasMany('App\SubCategory', 'category_id', 'id')->OrderBy('ordered', 'asc')->where('active', 1);
    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';
        $Category_active = $query['Category_active'] ?? '';

        if ($searchKey) {

            $q->where('name_ar', 'like', '%' . $searchKey . '%');

        }
        if ($Category_active != null) {

            $q->where('active', $Category_active);


        }


        return $q;

    }

    /**
     * @param $value
     */
    public function setImageSmallAttribute($value)
    {
        if (isset($value))
            $this->attributes['image_small'] = $value;
    }

    /**
     * @param $value
     */
    public function setImageLargeAttribute($value)
    {
        if (isset($value))
            $this->attributes['image_large'] = $value;
    }

    public function scopeActive($q)
    {
        $q->where('active',1);
        return $q;

    }
    public function items()
    {
        return $this->belongsToMany(Items::class, 'market','category_id','item_id','id','id')->orderBy('market.ordered')->active();
    }

}
