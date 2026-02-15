<?php

namespace App\Http\Middleware;

use App\Customer;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\JWTAuth;


class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */

    /**
     * Determine if the user is logged in to any of the given guards.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array  $guards
     * @return void
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    protected function authenticate($request, array $guards)
    {
        if (empty($guards)) {
            $guards = [null];
        }

        foreach ($guards as $guard) {
            if ($this->auth->guard($guard)->check()) {

                return $this->auth->shouldUse($guard);
            }
//            $customer =Customer::where('access_token',$request->bearerToken())->first() ;
//            if ($guard == CUSTOMER_GUARD &&  $customer ){
//                $user =   Auth::guard(CUSTOMER_GUARD)->login($customer);
//                $user =   auth(CUSTOMER_GUARD)->setToken('e9J0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vamluYS50ZXN0L2FwaS9hdXRoL2xvZ2luIiwiaWF0IjoxNjIxNDI2OTkxLCJleHAiOjE2MjI5Mzg5OTEsIm5iZiI6MTYyMTQyNjk5MSwianRpIjoiaUxWR0dYbEMwNW5MM05wRCIsInN1YiI6NDAsInBydiI6IjhiNDIyZTZmNjU3OTMyYjhhZWJjYjFiZjFlMzU2ZGQ3NmEzNjViZjIifQ.LRC7dcB7ss0a_kIeBqgqL1RJWAAAt3iJa02hbLRNMe0')->user();
////                $user =   $user->refresh('eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vamluYS50ZXN0L2Fwa');
//
//dd($user);
//                return $this->auth->shouldUse($guard);
//            }
        }


        throw new AuthenticationException(
            'Unauthenticated.', $guards, $this->redirectTo($request)
        );
    }

    protected function redirectTo($request)
    {
        return route('panel.login');
    }
}
