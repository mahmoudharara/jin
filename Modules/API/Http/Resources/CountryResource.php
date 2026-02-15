<?php


namespace Modules\API\Http\Resources;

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

        $data = [
            'id' => $this->id,
            'intro_state' => $this->intro_state,
            'short_name' => $this->short_name,
            'app' => $this->apps ? $this->apps->name : '',
            'app_id' => $this->app_id,
            'locale_name' =>$this->getAttributeByLocale($this->name),
            'locale_currency' => $this->getAttributeByLocale($this->currency),
            'locale_notification_text' => $this->getAttributeByLocale($this->notification_text),
            'image' => '',
            'languages' =>$this->languages->count()? (CountryLanguageResource::collection( $this->languages))->toArray(request()) :[],
            'places' => PlaceResource::collection( $this->places) ,
//            'sliders' => SliderCountryResource::collection( $this->sliders) ,
            'sliders' => SliderCountryResource::collection( $this->sliders) ,
            'config' => $this->appConfig ?(new CountryConfigResource($this->appConfig) )->toArray($request) : null,
            'icon_url' => $this->icon ? image_url_files($this->icon ) : '',
            'example' => $this->example,
            'default_language' => $this->currant_language ?? 'ar',
            'delivery_time' => $this->delivery_time,
            'is_delivery_on_time' => $this->is_delivery_on_time,
            'delivery_type' => $this->is_delivery_on_time ? 'on_time' : 'times',

            'delivery_note' =>$this->is_delivery_on_time?trans('lang.delivery_on_time_note',['attribute'=> $this->delivery_time]):null,

        ];


        return $data;

    }


}
