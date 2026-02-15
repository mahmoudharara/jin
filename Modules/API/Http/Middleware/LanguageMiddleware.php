<?php

namespace Modules\API\Http\Middleware;

use App\Country;
use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\Config;

class LanguageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        /**
         * check if the languages is sent with
         * request, if so change the dashboard language
         * @author
         */
        if ($lang = $request->header('Accept-Language')) {

            app()->setLocale($lang);                    // update the language @author
        }

        if ($country = $request->header('country_id') ){
            $countryModel=Country::find($country);

           if ($countryModel->timezone) {
               config()->set('app.timezone', $countryModel->timezone);
               date_default_timezone_set($countryModel->timezone);
           }



        }


        return $next($request);
    }
}
