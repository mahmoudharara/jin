<?php

namespace Modules\API\Repositories;



use App\Customer;

use App\DeliveryTeam;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

use Modules\API\Interfaces\AuthInterface;
use Tymon\JWTAuth\Exceptions\JWTException;


class AuthDeliveryRepository extends AuthRepository
{


    public $modelPath = DeliveryTeam::class;
    public $guard = DELIVERY_GUARD;


}
