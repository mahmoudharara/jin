<?php

namespace App;


use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Entities\Item;

class PieceItem extends BaseModel
{
    use SoftDeletes;

    /**
     * model columns
     *
     * @author WeSSaM
     * @var array
     */
    protected $fillable = [
        'piece_id',
        'text',
        'related_to',
        'category_id',
        'sub_category_id',
        'group_id',
        'brand_id',
        'item_id',
        'locations',
        'link',
        'image',
        'is_active',
        'position',
    ];

    /**
     * translated attributes used in storing and updating model
     *
     * @author WeSSaM
     * @var array
     */
    public static $translatedAttributes = [
        'text',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'text' => 'array'
    ];
    /**
     * return text by the current language
     *
     * @return mixed
     * @author WeSSaM
     */
    public function getLocaleTextAttribute()
    {
        return $this->getAttributeByLocale($this->text);
    }


    /**
     * return the content value depends on type
     *
     * @return mixed|string
     * @author WeSSaM
     */
    public function getItemValueAttribute()
    {
        switch ($this->related_to) {
            case 1 :
                return $this->item->locale_name;
            case 2 :
                return $this->category->locale_name;
            case 3 :
                return $this->subCategory->locale_name;
            case 4 :
                return $this->group->locale_name;
            case 5 :
                return $this->link;
            case 6 :
                return $this->brand->locale_name;
            default :
                return "";
        }
    }


    public function getValueAttribute()
    {
        switch ($this->related_to) {
            case 1 :
                return $this->item->id;
            case 2 :
                return $this->category->id;
            case 3 :
                return $this->subCategory->id;
            case 4 :
                return $this->group->id;
            case 5 :
                return $this->link;
            case 6 :
                return $this->brand->id;
            default :
                return "";
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id', 'id')->withDefault(['locale_name' => '']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id')->withDefault(['locale_name' => '']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id', 'id')->withDefault(['locale_name' => '']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id')->withDefault(['locale_name' => '']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @author WeSSaM
     */
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id')->withDefault(['locale_name' => '']);
    }


    /**
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     * @author WeSSaM
     */
    public function getLocations()
    {
        return Locations::query()->whereIn('id', json_decode($this->locations) ? json_decode($this->locations) : [])->get();
    }
}
