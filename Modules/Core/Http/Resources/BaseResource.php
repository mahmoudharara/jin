<?php


namespace Modules\Core\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return $this->toArray($request);
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForFind($request)
    {
        return $this->toArray($request);
    }

    /**
     * @param Request $request
     * @param $attribute
     * @param bool $is_image
     * @return array
     */
    public function appendTranslatedAttributes(Request $request, $attribute, $is_image = false)
    {
        $data = [];

        $value = $this->$attribute;
        if (!is_array($value))
            $value = json_decode($value);

        foreach (collect($value) as $locale => $value) {
            $data[$attribute . '_' . $locale] = $value;
            if ($is_image)
                $data[$attribute . '_url_' . $locale] = image_url_files($value);
        }
        $data['locale_' . $attribute] = @$data[$attribute . "_" . current_locale()];

        if ($is_image)
            $data[$attribute . '_url'] = @$data[$attribute . "_url_" . current_locale()];


//        if (is_array($this->$attribute))
//            $value = is_object(@$this->$attribute) || is_array(@$this->$attribute) ? @$this->$attribute : json_decode(@$this->$attribute);


//        $data = collect(locales())->map(function ($language, $locale) use ($value, $is_image, $attribute) {
//            $result = [];
//            $result[$attribute . '_' . $locale] = !is_array($value) ? @$value->$locale : $value[$locale];
//            if ($is_image) {
//                $result[$attribute . '_url_' . $locale] = image_url(@$value->$locale);
//            }
//            return $result;
//        });
//        foreach (locales() as $locale => $language) {
//
//            $data[$attribute . '_' . $locale] = !is_array($value) ? @$value->$locale : $value[$locale];
////            dd($data);
//
//            if ($is_image) {
//                $data[$attribute . '_url_' . $locale] = image_url(@$value->$locale);
//            }
//        }

//        $data['locale_' . $attribute] = $data[$attribute . "_" . current_locale()];
//        if ($is_image)
//            $data[$attribute . '_url'] = $data[$attribute . "_url_" . current_locale()];
//        dd($data);
        return $data;
    }



}
