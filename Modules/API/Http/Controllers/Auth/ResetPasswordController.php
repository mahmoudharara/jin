<?php

namespace App\Http\Controllers\Api\Auth;

use App\Customer;
use App\Http\Controllers\Controller;
use App\Http\Requests\CodeRequest;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }


    /**
     * check if code is valid
     * @author
     *
     * @param
     * @return mixed
     */
    public function verifyCode()
    {

    }

    /**
     * send code
     *
     * @author
     * @param CodeRequest $request
     * @return mixed
     */
    public function sendCode(CodeRequest $request)
    {
        $customer = Customer::query()->where(['mobile' => $request->mobile, 'country_id' => $request->country_id])->first();
        if (isset($user)) {
            $verificationCode = $user->createCode($request->type);
            return response()->api(SUCCESS_STATUS, trans('lang.code_send_successfully'), $verificationCode->code);
        }
        return response()->api(ERROR_RESPONSE, trans('lang.mobile_not_found'));
    }

    /**
     * @author
     * @param
     * @return mixed
     */
    public function reset( )
    {

    }

}
