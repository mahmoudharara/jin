<?php

namespace Modules\API\Http\Controllers;


use Modules\API\Repositories\AuthRepository;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends APIController
{

    public $authRepository;

    use AuthenticatesUsers;

    /**
     * @author
     * AuthController constructor.
     * @param AuthRepository $authRepository
     */
    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }


    public function login(Request $request)
    {

    }

    /**
     * @author
     * @param Request $request
     * @return array
     */
    public function credentials(Request $request)
    {
        return array($this->username() => $request->get($this->username()), 'verify_code' => $request->get('verify_code'));
    }


    /**
     * @author
     * @return string
     */
    public function username()
    {
        return 'username';
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout($auth = 'api')
    {
        if (auth($auth)->check()) {
            $user = auth($auth)->user();
            auth($auth)->logout();
        }
        event(new UserAuthentication(LOGOUT_TRANSACTION, $user));                       // register user's logout transaction @author Amr
        return response()->api(SUCCESS_RESPONSE, trans('lang.logged_out_successfully'));
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh($auth = 'api')
    {
        $data = null;
        $token = null;
        if (auth($auth)->check()) {
            $token = auth($auth)->refresh();
        } elseif (auth(ADMIN_GUARD)->check()) {
            $token = auth($auth)->refresh();
        } elseif (auth(USER_GUARD)->check()) {
            $token = auth($auth)->refresh();
        }
        if (is_null($data))
            return response()->api(ERROR_RESPONSE, trans('Auth::lang.token_refreshed_error'));
        event(new UserAuthentication(3));                       // register user's logout transaction @author Amr
        return $this->authenticated($token);
    }

    /**
     * @author
     * @param $token
     */
    protected function authenticated($token)
    {
        $user = $this->user();
        if (isset($user) && request()->has('fcm_token'))
            $user->update(['fcm_token' => request()->get('fcm_token')]);
    }

    /**
     * @author
     * @return mixed
     */
    public function guard()
    {

        return Auth::guard($this->authRepository->getGuard());
    }


    /**
     * @author
     * @return mixed
     */
    public function user()
    {
        return $this->guard()->user();
    }
}
