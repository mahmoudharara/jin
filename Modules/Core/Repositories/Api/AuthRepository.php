<?php

namespace Modules\Core\Repositories\Api;

use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Modules\Core\Events\UserAuthentication;
use Modules\Core\Exceptions\AuthenticationException;
use Modules\Core\Interfaces\AuthInterface;

/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 05/04/2020
 * Time: 9:44 PM
 */
class AuthRepository implements AuthInterface
{


    public $modelPath = User::class;
    public $guard = USER_GUARD;

    /**
     * @author WeSSaM
     * @param $credentials
     * @return mixed
     * @throws AuthenticationException
     */
    public function login($credentials)
    {
//        dd($credentials);
        Config::set('jwt.user', $this->modelPath);                        // change jwt user @author WeSSaM
        Config::set('auth.providers.users.model', $this->modelPath);      // load the user model @author WeSSaM

        if (!$token = $this->guard()->attempt($credentials))
            throw new AuthenticationException(trans('Auth::lang.user_not_found'));

//        if ($this->guard()->user() && $this->guard()->user()->status == INACTIVE)
//            throw new AuthenticationException(trans('Auth::lang.user_not_active_found'));
//
//        if ($this->guard()->user() && $this->guard()->user()->status == SUSPENDED)
//            throw new AuthenticationException(trans('Auth::lang.user_suspended'));

        event(new UserAuthentication(LOGIN_TRANSACTION));    // register user's login transaction      @author WeSSaM

        return $token;
    }

    /**
     * @author WeSSaM
     * @param string $auth
     * @return mixed
     */
    public function logout($auth = USER_GUARD)
    {
        // TODO: Implement logout() method.
    }

    /**
     * @author WeSSaM
     * @param string $auth
     * @return mixed
     */
    public function refresh($auth = USER_GUARD)
    {
        // TODO: Implement refresh() method.
    }


    /**
     * @author WeSSaM
     * @return mixed
     */
    public function guard()
    {
        return Auth::guard($this->guard);
    }

    /**
     * @return string
     */
    public function getModelPath(): string
    {
        return $this->modelPath;
    }

    /**
     * @param string $modelPath
     */
    public function setModelPath(string $modelPath): void
    {
        $this->modelPath = $modelPath;
    }

    /**
     * @return string
     */
    public function getGuard(): string
    {
        return $this->guard;
    }

    /**
     * @param string $guard
     */
    public function setGuard(string $guard): void
    {
        $this->guard = $guard;
    }
}