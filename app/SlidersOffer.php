<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class SlidersOffer extends BaseModel
{
    protected $table = "sliders_offers";
    protected $fillable = [
        'id',
        'image_ar',
        'image_tr',
        'type',
        'country_id',
        'url',
        'customer_type',
        'section_id',
        'item_ids',
        'is_active',
        'locations',
        'to_all',
        'image'
    ];

    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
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
    public static $columns = [
        [
            'text' => 'slidersoffer.image',
            'value' => 'image_url',
            'component' => 'img-holder'
        ],
        [
            'text' => 'slidersoffer.type',
            'value' => 'type_text',
        ],
        [
            'text' => 'activate',
            'value' => 'is_active'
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
            'route' => 'offer-slider.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'icon' => 'mdi-delete',
        ],
    ];


    /**
     * @author WeSSaM
     * @return array|\Illuminate\Contracts\Translation\Translator|string|null
     */
    public function getTypeTextAttribute()
    {
        switch ($this->type) {
            case 1 :
                return trans('panel.SliderLink');
            case 2 :
                return trans('panel.SliderCategory');
            case  3 :
                return trans('panel.SliderItem');
            default :
                return trans('panel.NoInteractive');
        }
    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';
        $Category_active = $query['Category_active'] ?? '';

        if ($searchKey) {
            $q->Where('codetext', 'like', '%' . $searchKey . '%');
        }


        if ($Category_active != null) {

            $q->where('active', $Category_active);


        }
        return $q;

    }

    /**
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
