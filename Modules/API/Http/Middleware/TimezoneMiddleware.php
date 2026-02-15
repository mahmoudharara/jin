<?php

namespace Modules\API\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class TimezoneMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {

        if ($request->header('Timezone')){
            config()->set('app.timezone', $request->header('Timezone'));
            date_default_timezone_set($request->header('Timezone'));
            Artisan::call('cache:clear');
            ($request->header('Timezone'));
        }

        return $next($request);
    }
}
