<?php

namespace App;

use Illuminate\Database\Eloquent\SoftDeletes;

class Piece extends BaseModel
{
    use SoftDeletes;

    /**
     * model columns
     *
     * @author WeSSaM
     * @var array
     */
    protected $fillable = [
        'title',
        'description',
        'banner',
        'locations',
        'category_id',
        'country_id',
        'sub_category_id',
        'group_id',
        'type',
        'image1',
        'image2',
        'image3',
        'products_source',
        'background_color',
        'text_color',
        'is_active',
        'position',
    ];

    const TEXT_BANNER = 6;
    const FAVORITE = 3;
    const CATEGORIES = 1;
    const BRANDS = 2;
    const ITEMS  = 8;
    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
        'title',
        'description',
        'banner',
    ];
    /**
     * @var array
     */
    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'banner' => 'array',
    ];


    /**
     * return title by the current language
     *
     * @return mixed
     * @author WeSSaM
     */
    public function getLocaleTitleAttribute()
    {
        return $this->getAttributeByLocale($this->title);
    }


    /**
     * return description by the current language
     *
     * @return mixed
     * @author WeSSaM
     */
    public function getLocaleDescriptionAttribute()
    {
        return $this->getAttributeByLocale($this->description);
    }
    /**
     * return banner by the current language
     *
     * @return mixed
     * @author WeSSaM
     */
    public function getLocaleBannerAttribute()
    {
        return $this->getAttributeByLocale($this->banner);
    }


    /**
     * @param $value
     * @author WeSSaM
     */
    public function setImage1Attribute($value)
    {
        if (isset($value))
            $this->attributes['image1'] = $value;
    }

    /**
     * @param $value
     * @author WeSSaM
     */
    public function setImage2Attribute($value)
    {
        if (isset($value))
            $this->attributes['image2'] = $value;
    }

    /**
     * @param $value
     * @author WeSSaM
     */
    public function setImage3Attribute($value)
    {
        if (isset($value))
            $this->attributes['image3'] = $value;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     * @author WeSSaM
     */
    public function items()
    {
        return $this->hasMany(PieceItem::class, 'piece_id', 'id')->orderBy('position', 'ASC');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id') ;
    }
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id', 'id') ;
    }
//    public function favorites()
//    {
//        return auth('customer-api')->check() ? auth('customer-api')->user()->customerFavorite() : [];
//    }

    /**
     * @return array
     * @author WeSSaM
     */
    public function getFavoritesAttribute()
    {
        return auth('customer-api')->check() ? auth('customer-api')->user()->customerFavorite : [];
    }

}
