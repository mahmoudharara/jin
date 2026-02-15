<?php

namespace   Modules\API\Http\Controllers\Delivery;




use App\Customer;
use App\DeliveryTeam;
use App\User;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Modules\API\Http\Controllers\AuthController;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Http\Resources\DeliveryResource;
use Modules\API\Repositories\AuthDeliveryRepository;
use Modules\API\Repositories\AuthRepository;

class LoginController extends AuthController
{
    public $authRepository;


    /**
     * LoginController constructor.
     * @param AuthDeliveryRepository $authRepository
     */
    public function __construct(AuthDeliveryRepository $authRepository)
    {
        $this->authRepository = $authRepository;
        parent::__construct($this->authRepository);
    }


    /**
     * @author
     * @return string
     */
    public function username()
    {
        return 'mobile';
    }

    /**
     * @author
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Auth\AuthenticationException
     */
    public function login(Request $request)
    {


        $token = $this->attempt($request);
        !$token ?: $this->authenticated($token);

        return response()->api(SUCCESS_RESPONSE, trans('lang.successfully_logged_in'), [
            'access_token' => $token,
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
            'token_type' => 'Bearer',
            'auth' =>new DeliveryResource($this->guard()->user()),
        ]);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthenticationException
     */
    public function attempt(Request $request)
    {

        $delivery= DeliveryTeam::query()->where(['mobile' => $request->mobile])->first();

        if (isset($delivery) && ($request->password == $delivery->password) )
            return $this->guard()->login($delivery);

        throw new AuthenticationException(trans('lang.unauthenticated'));
    }

    /**
     * @author
     * @param $token
     */
    protected function authenticated($token)
    {
        $user = $this->user();

    }
    public function re_login(Request $request)
    {

        $delivery= DeliveryTeam::query()->where(['mobile' => $request->mobile])->first();

        if (!$delivery)
            throw new AuthenticationException(
                'Unauthenticated.'
            );

        $token =  $this->guard()->login($delivery);

        return response()->api(SUCCESS_RESPONSE, trans('lang.successfully_logged_in'), [
            'access_token' => $token,
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
            'token_type' => 'Bearer',
            'auth' =>new DeliveryResource($this->guard()->user()),
        ]);
    }
}
