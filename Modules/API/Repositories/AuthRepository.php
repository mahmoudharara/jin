<?php

namespace Modules\API\Repositories;



use App\Customer;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

use Modules\API\Interfaces\AuthInterface;
use Tymon\JWTAuth\Exceptions\JWTException;


class AuthRepository implements AuthInterface
{


    public $modelPath = Customer::class;
    public $guard = CUSTOMER_GUARD;

    /**
     * @param $credentials
     * @return mixed
     * @throws AuthenticationException
     */
    public function login($credentials)
    {

    }

    /**
     * @author WeSSaM
     * @param string $auth
     * @return mixed
     */
    public function logout($auth = CASHIER_GUARD)
    {
        // TODO: Implement logout() method.
    }

    /**
     * @author WeSSaM
     * @param string $auth
     * @return mixed
     */
    public function refresh($auth = CASHIER_GUARD)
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
