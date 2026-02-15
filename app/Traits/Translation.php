<?php


namespace App\Traits;


use Illuminate\Support\Facades\App;

trait Translation
{


    /**
     * overwrite get attribute to get value by current locale
     *
     * @param $key
     * @return mixed|null
     * @author WeSSaM
     */
    public function getAttribute($key)
    {
        if (!in_array($key, $this->getTranslatedAttributes()))
            return parent::getAttribute($key);

        $data = json_decode($this->getAttributeFromArray($key));
        $locale = request()->has('lang') && request()->get('lang') != null ? request()->get('lang') : App::getLocale();
        if (isset($data) && isset($data->$locale))
            return $data->$locale;

        return null;
    }

    /**
     * @param $key
     * @param $value
     * @return $this|array|mixed
     * @author WeSSaM
     */
    public function setAttribute($key, $value)
    {
        if (!in_array($key, $this->getTranslatedAttributes()))
            return parent::setAttribute($key, $value);

        if (is_array($value)) {
            $this->attributes[$key] = json_encode($value);
            return $this;
        }


        $this->attributes[$key] = $this->__prepare($key, $value);
        return $this;
    }

    /**
     *
     *
     * @author WeSSaM
     * @param $key
     * @param $value
     * @return false|string
     */
    public function __prepare($key, $value)
    {
        $lang = request()->has('lang') && request()->get('lang') != null ? request()->get('lang') : config('app.locale');
        if (!isset($this->$key)) {
            $array = [];
            $array[$lang] = $value;
            return json_encode($array);
        }

        $data = json_decode($this->getAttributeFromArray($key));
        $data->$lang = $value;
        return json_encode($data);
    }

    /**
     * translated attribute from $fillable
     *
     * @return array
     * @author WeSSaM
     */
    public function getTranslatedAttributes()
    {
        return [];
    }
}