<?php
/**
 * Created by PhpStorm.
 * User: Mahmoud
 * Date: 10/18/2018
 * Time: 12:17 PM
 */


namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class APILanguage
{

    public function handle($request, Closure $next)
    {
        $langs = $request->header('Accept-Language');

        if(!$langs)
        App::setLocale('tr');

        elseif($langs == 'ar')
            App::setLocale('ar');
        else
            App::setLocale('tr');


        return $next($request);
    }
}