<?php

namespace App;

class SubCategory extends BaseModel
{
    protected $table = "sub_category";
    protected $fillable = [
        'id',
        'name_ar',
        'name_tr',
        'category_id',
        'image_ar',
        'image_tr',
        'image_sm_ar',
        'image_sm_tr',
        'lang',
        'ordered',
        'name',
        'active',
        'created_at',
        'updated_at',
    ];
    /**
     * @var array
     */
    protected $casts = [
        'name' => 'array',
    ];

    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
        'name',
    ];

//    protected $with = ['market'];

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
            'text' => 'sub_category.name',
            'value' => 'locale_name',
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
            'route' => 'sub-category.edit',
            'icon' => 'mdi-pencil',
            'color' => 'success'
        ],
        [
            'key' => 'delete',
            'icon' => 'mdi-delete',
            'color' => 'danger'
        ],
    ];


    protected $appends = ['locale_name'];

    /**
     * @return mixed
     * @author WeSSaM
     */
    public function getLocaleNameAttribute()
    {
        return $this->getAttributeByLocale($this->name);
    }

    /**
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function category_details()
    {
        return $this->belongsTo('App\Category', 'category_id', 'id');
    }

    public function market()
    {
        return $this->hasMany(Market::class, 'sub_category_id');
    }
    public function items()
    {
//        ->with('sulalaItem')
        return $this->belongsToMany(Items::class, 'market','sub_category_id','item_id','id','id')->orderBy('market.ordered')->where('active',1);
    }
    public function ScopeActive($q){
        $q->where('active',1);
    }
}
