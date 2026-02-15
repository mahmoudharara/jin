<?php
/**
 * Created by PhpStorm.
 * User: Mahmoud
 * Date: 10/18/2018
 * Time: 12:17 PM
 */


namespace App\Http\Middleware;

use App\Customer;
use App\DeliveryTeam;
use App\CustomerNotification;
use App\Providers\FCMServiceProvider;
use Closure;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class DeliveryAPI
{
    public function handle($request, Closure $next)
    {
//        date_default_timezone_set('Europe/Istanbul');
        $token = $request->header("Access-token");  //check if there's token in the header

        if (!$token)
            return response(['code' => '402', 'message' => 'Unauthorized.',"token"=>$token], 200);

        $authorizedPerson = DeliveryTeam::where('access_token', $token)->first();  //check if the token is exist
        if (!$authorizedPerson)
            return response(['code' => '401', 'message' => 'Unauthorized.'], 200);

        $request->merge(['authData' => $authorizedPerson->toArray()]);
        //return $request;
        return $next($request);


    }
}
