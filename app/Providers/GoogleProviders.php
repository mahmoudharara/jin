<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;

class GoogleProviders extends ServiceProvider
{
    public function __construct(){}

    public function GetCityName($lat,$long,$lang='ar'){
        $geocode=file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?latlng='.$lat.','.$long.'&sensor=true&language='.$lang.'&key='.env('GOOGLE_MAP_KEY1').'');
        //print_r($geocode);
        $output= json_decode($geocode);

        return $output->status == 'OK' ? $output->results[3]->formatted_address : "";
    }

}
