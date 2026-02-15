<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Core\Events\UserAuthentication;
use Modules\Core\Http\Resources\AuthResource;
use Modules\Core\Repositories\Api\AuthRepository;


class AuthController extends Controller
{

    public $authRepository;

    /**
     * @author WeSSaM
     * AuthController constructor.
     * @param AuthRepository $authRepository
     */
    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    /**
     * @author WeSSaM
     * @param Request $request
     * @return mixed
     * @throws \Modules\Core\Exceptions\AuthenticationException
     */
    public function login(Request $request)
    {
        $token = $this->authRepository->login($this->credentials($request));
        !$token ?: $this->authenticated($token);
        return response()->api(SUCCESS_RESPONSE, trans('lang.successfully_logged_in'), [
            'access_token' => $token,
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
            'token_type' => 'Bearer',
            'auth' => (new AuthResource(auth(USER_GUARD)->user()))->serializeForEdit($request),
            'scopes' => auth(USER_GUARD)->check() ? auth(USER_GUARD)->user()->sanitizePermissions() : []
        ]);
    }

    /**
     * @author WeSSaM
     * @param Request $request
     * @return array
     */
    public function credentials(Request $request)
    {
        return array($this->username() => $request->get($this->username()), 'password' => $request->get('password'));
    }


    /**
     * @author WeSSaM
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
        } else if (auth(ADMIN_GUARD)->check()) {
            $user = auth(ADMIN_GUARD)->user();
            auth(ADMIN_GUARD)->logout();
        } else if (auth(USER_GUARD)->check()) {
            $user = auth(USER_GUARD)->user();
            auth(USER_GUARD)->logout();
        }
        event(new UserAuthentication(LOGOUT_TRANSACTION, $user));                       // register user's logout transaction @author WeSSaM
        return response()->api(SUCCESS_RESPONSE, trans('Auth::lang.logged_out_successfully'));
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
        event(new UserAuthentication(3));                       // register user's logout transaction @author WeSSaM
        return $this->authenticated($token);
    }

    /**
     * @author WeSSaM
     * @param $token
     */
    protected function authenticated($token)
    {


    }

    /**
     * @author WeSSaM
     * @return mixed
     */
    public function guard()
    {
        return Auth::guard($this->authRepository->getGuard());
    }
}
