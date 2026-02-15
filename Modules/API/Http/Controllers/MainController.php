<?php

namespace Modules\API\Http\Controllers;

use App\Country;


use App\Http\Controllers\Controller;
use Modules\API\Http\Resources\CountryResource;
use Modules\Core\Http\Controllers\BaseEndpoint;


class MainController extends Controller
{

    public function splashScreen()
    {
        $country = Country::find(request()->header('country_id'));
        $data =
            [
                'country' => $country ? (new CountryResource($country))->toArray(request()) : null,
                'delivery_type' => optional($country)->is_delivery_on_time ? 'on_time' : 'times',
                'note' => 'ملاحظة تطبيق جينا مرحبا بكم',
                'delivery_note' => optional($country)->is_delivery_on_time?trans('lang.delivery_on_time_note',['attribute'=> optional($country)->delivery_time]):null,
                'delivery_time' => optional($country)->is_delivery_on_time?optional($country)->delivery_time:null,
            ];

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully'), $data);


    }

}
