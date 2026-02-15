<?php

namespace Modules\Core\Interfaces;

/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 05/04/2020
 * Time: 9:46 PM
 */
interface AuthInterface
{

    /**
     * @author WeSSaM
     * @param $credentials
     * @return mixed
     */
    public function login($credentials);


    /**
     * @author WeSSaM
     * @param string $auth
     * @return mixed
     */
    public function logout($auth = USER_GUARD);


    /**
     * @author WeSSaM
     * @param string $auth
     * @return mixed
     */
    public function refresh($auth = USER_GUARD);


    /**
     * @author WeSSaM
     * @return mixed
     */
    public function guard();
}