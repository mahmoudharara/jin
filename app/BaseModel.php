<?php

namespace App;

use App\Traits\SetTimeZone;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class BaseModel extends Model
{
//  use SetTimeZone;

//
//    /**
//     * Translated Attributes
//     *
//     * @author WeSSaM
//     */
//    protected $translatedAttributes = [];

    /**
     * filter by translations
     * if $required_columns has items then all columns will be required for filtering
     *
     *
     * @param $q
     * @param array $required_columns
     * @return mixed
     * @author WeSSaM
     */
    public function scopeFilterByTranslations($q, $required_columns = [])
    {
//        if ($this->translations()->exists())
//        return $q->whereHas('translations', function ($innerQuery) use ($required_columns) {
//            $innerQuery = $innerQuery->where('locale', get_current_locale());
//            foreach ($required_columns as $column) {
//                $innerQuery = $innerQuery->whereNotNull($column);
//            }
//        });

//        return $q;
    }

    /**
     * Scope Search for inherited models
     *
     * @param $q
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function scopeSearch($q, Request $request)
    {
        return $q;
    }

    /**
     * @return mixed
     * @author WeSSaM
     */
    public function getLocaleNameAttribute()
    {
        return $this->getAttributeByLocale($this->name);
    }


    /**
     * @param string $attribute
     * @param string $format
     * @return string
     * @author WeSSaM
     */
    public function formatToDate($attribute = 'created_at', $format = 'Y-m-d')
    {
        return Carbon::parse($this->$attribute)->format($format);
    }


    /**
     * get attribute from object
     * this function perform json string decoding if value is not object
     *
     *
     * @param $value
     * @param null $locale
     * @return mixed
     */
    public function getAttributeByLocale($value, $locale = null)
    {
        if (!isset($locale))
            $locale = App::getLocale();


        if (is_object($value) || is_array($value))
            return $value[$locale] ?? '';


        return @json_decode($value)->$locale;
    }


    /**
     * scope returns query of active records
     *
     * @param $q
     * @return mixed
     * @author WeSSaM
     */
    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }
    public static function getActions(){

    }

    /**
     * @param Builder $q
     * @param $attribute
     * @param $value
     * @param string $operator
     * @return Builder
     */
    public function filterByJson(Builder $q, $attribute, $value, $operator = "LIKE", $query = 'whereRaw')
    {
        $q = isset($value) ? $q->{$query}('LOWER(JSON_EXTRACT(' . $attribute . ', "$.' . app()->getLocale() . '")) like ?', ['"%' . strtolower($value) . '%"']) : $q;
        return $q;
    }
}
