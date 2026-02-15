<?php
/**
 * Created by PhpStorm.
 * User: Mahmoud
 * Date: 10/18/2018
 * Time: 12:17 PM
 */


namespace App\Http\Middleware;

use App\User;

use Closure;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class OrdersMiddle
{
    public function handle($request, Closure $next)
    {
        view()->composer('*', function($view) {
            $roles = str_replace('[','',auth()->user()->locations);
            $roles = str_replace(']','',$roles);
            $loc = explode(',',$roles);
            if(Auth::user()->locations != 1) {
                $ordersTotal = Orders::with('location_data.location')
                    ->whereHas('location_data', function ($query) use ($loc) {
                        $query->whereIn('location_id', $loc);
                    })->sum('total');
            }else{
                $ordersTotal = Orders::with('location_data.location')->sum('total');
            }
            $view->with('ordersTotal', number_format(floatval($ordersTotal),2,'.',''));
        });
        //return $request;
        return $next($request);
    }
}
