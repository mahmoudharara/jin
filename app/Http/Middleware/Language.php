<?php
/**
 * Created by PhpStorm.
 * User: Mahmoud
 * Date: 10/18/2018
 * Time: 12:17 PM
 */


namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use App\Orders;
use App\Contacts;
use App\Country;

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class Language
{
    public function handle($request, Closure $next)
    {
        if (Session::has('applocale') AND array_key_exists(Session::get('applocale'), Config::get('languages'))) {
            App::setLocale(Session::get('applocale'));
        }
        else { // This is optional as Laravel will automatically set the fallback language if there is none specified
            Session::put('applocale', Config::get('app.fallback_locale'));
            App::setLocale(Config::get('app.fallback_locale'));
        }

        view()->composer('*', function($view) {
//            $roles = str_replace('[','',auth()->user()->locations);
//            $roles = str_replace(']','',$roles);
//            $loc = explode(',',$roles);
//            if(auth()->user()->locations != 1) {
//                $ordersTotal = Orders::with('location_data.location')
//                    ->whereHas('location_data', function ($query) use ($loc) {
//                        $query->whereIn('location_id', $loc);
//                    })->sum('total');
//            }else{
//                $ordersTotal = Orders::with('location_data.location')->sum('total');
//            }
            //$ordersTotal = Orders::with('location_data.location')->sum('total');



        });


            view()->composer('*', function($view) {
                $countries_data = [];
                $ordersTotal = 0.0;
                $app_image = asset('logo.png');
                $countM = 0;
                if(auth()->check()) {
                    $ordersTotal = Orders::whereHas('customer_details', function ($query){
                        $query->where('country_id',auth()->user()->current_country);
                    })->sum('total');
                    if(auth()->id() == 1){
                        $countries_data = Country::get();

                    }else{
                        $countries_data = Country::whereIn('id', json_decode(auth()->user()->countries))->get();

                    }

                    $logo = Country::with('apps')->where('id',auth()->user()->current_country)->first();
                    $app_image = env('Upload_URL').$logo->apps->image ?? '';

                    $countM = Contacts::whereHas('customer_data',function ($q){
                        return $q->where('country_id',auth()->user()->current_country);
                    })->where('type',0)->where('deleted_at',null)->count();
                    $lang = explode(',',auth()->user()->langs);
                    try {
                        if(count($lang) == 1){
                            Session::put('applocale', current($lang));
                            App::setLocale(Session::get('applocale'));
                        }


                    }catch (\Exception $e){
                        echo $e;
                    }

                }



//                View::share('countM',$countM);
//                View::share('SMS',"");
                $view->with('countM', $countM);
                $view->with('SMS', "");


                $view->with('app_image', $app_image);
                $view->with('countries_data', $countries_data);
                $view->with('ordersTotal', number_format(floatval($ordersTotal),2,'.',''));

            });

        return $next($request);
    }
}
