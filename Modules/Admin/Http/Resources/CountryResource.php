<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class CountryResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $translatedName = $this->appendTranslatedAttributes($request, 'name');
        $translatedText = $this->appendTranslatedAttributes($request, 'notification_text');
        $translatedCurrency = $this->appendTranslatedAttributes($request, 'currency');
        $data = [
            'id' => $this->id,
            'intro_state' => $this->intro_state,
            'short_name' => $this->short_name,
            'app' => $this->apps ? $this->apps->name : '',
            'app_id' => $this->app_id,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'icon_url' => $this->icon ? image_url_files($this->icon ) : '',
            'example' => $this->example,
            'default_language' => $this->currant_language,
            'delivery_time' => $this->delivery_time,
            'is_delivery_on_time' => $this->is_delivery_on_time,
            'timezone' => $this->timezone,
            'delivery_type' => $this->is_delivery_on_time ? 'on_time' : 'times',

        ];
        return array_merge($data, $translatedName, $translatedCurrency, $translatedText);
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return array_merge($this->toArray($request), [
            'languages' => $this->languages->pluck('id')->toArray(),
            'places' => $this->placesConfig->pluck('id')->toArray(),
            'close_data' => json_decode($this->close_data),
        ]);
    }
}
