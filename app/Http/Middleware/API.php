<?php
/**
 * Created by PhpStorm.
 * User: Mahmoud
 * Date: 10/18/2018
 * Time: 12:17 PM
 */


namespace App\Http\Middleware;

use App\Customer;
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

class API
{
    public function handle($request, Closure $next)
    {
//        date_default_timezone_set('Europe/Istanbul');
        $token = $request->header("Access-token");  //check if there's token in the header

        if (!$token)
            return response(['code' => 402, 'message' => 'Unauthorized.',"token"=>$token], 200);
        $authorizedPerson = Customer::where('access_token', $token)->first();  //check if the token is exist
        if (!$authorizedPerson)
            return response(['code' => 401, 'message' => 'Unauthorized.'], 200);


        $unreadCount = CustomerNotification::where('customer_id',$authorizedPerson->id)->where('read_at',null)->count();
        $FCM = new FCMServiceProvider();
        $FCM->Update($authorizedPerson->id,($unreadCount));

        if ($request->hasHeader('version_name')){
            $version_name = $request->header('version_name');
            $obj = Customer::find($authorizedPerson->id);
            if(!empty($version_name)){
                $obj->version_name = $version_name;
                $obj->save();
            }

        }

        $request->merge(['authData' => $authorizedPerson->toArray()]);
        //return $request;
        return $next($request);
    }
}
