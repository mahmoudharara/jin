<?php

namespace Modules\API\Interfaces;

interface AuthInterface
{

    /**
     * @author
     * @param $credentials
     * @return mixed
     */
    public function login($credentials);


    /**
     * @author
     * @param string $auth
     * @return mixed
     */
    public function logout($auth = USER_GUARD);


    /**
     * @author
     * @param string $auth
     * @return mixed
     */
    public function refresh($auth = USER_GUARD);


    /**
     * @author
     * @return mixed
     */
    public function guard();
}
