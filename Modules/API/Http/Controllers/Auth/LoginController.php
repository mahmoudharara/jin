<?php

namespace   Modules\API\Http\Controllers\Auth;




use App\Customer;
use App\User;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Modules\API\Http\Controllers\AuthController;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Repositories\AuthRepository;

class LoginController extends AuthController
{
    public $authRepository;


    /**
     * LoginController constructor.
     * @author
     * @param AuthRepository $authRepository
     */
    public function __construct(AuthRepository $authRepository)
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
            'auth' => new CustomerResource($this->guard()->user()),
        ]);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthenticationException
     */
    public function attempt(Request $request)
    {

        $request['mobile'] = ltrim($request->mobile, '0');
        $customer= Customer::query()->where(['mobile' => $request->mobile, 'country_id' => $request->country_id])->first();


        if (isset($customer) && ($request->verify_code == $customer->verify_code) )
            return $this->guard()->login($customer);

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
        $request['mobile'] = ltrim($request->mobile, '0');
        $customer= Customer::query()->where(['mobile' => $request->mobile, 'country_id' => $request->country_id])->first();

        if (!$customer)
            throw new AuthenticationException(
                'Unauthenticated.'
            );

        $token =  $this->guard()->login($customer);

        return response()->api(SUCCESS_RESPONSE, trans('lang.successfully_logged_in'), [
            'access_token' => $token,
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
            'token_type' => 'Bearer',
            'auth' => new CustomerResource($this->guard()->user()),
        ]);
    }

    public function logout($auth = CUSTOMER_GUARD)
    {
        if (auth($auth)->check()) {
            $user = auth($auth)->user();
            $customer= Customer::query()->where(['id' => $user->id])->first();

            $customer->update([
                'device_token'=>null
            ]);

            auth($auth)->logout();
        }
         return response()->api(SUCCESS_RESPONSE, trans('lang.logged_out_successfully'));
    }



}
