<?php

namespace Modules\API\Http\Controllers\Auth;


use App\Country;
use App\Customer;
use App\CustomerAddresses;
use App\CustomerSMS;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Providers\SMSServiceProvider;

class RegisterController extends Controller
{
    /*
   |--------------------------------------------------------------------------
   | Register Controller
   |--------------------------------------------------------------------------
   |
   | This controller handles the registration of new users as well as their
   | validation and creation. By default this controller uses a trait to
   | provide this functionality without requiring any additional code.
   |
   */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    private $FCM, $SMS, $Pusher;

    public function __construct()
    {
        $this->SMS = new SMSServiceProvider();
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function register(\Modules\API\Http\Requests\UserRequest $request)
    {

//        $this->validator($request->all())->validate();
        $request['mobile'] = ltrim($request->mobile, '0');
        $customer = Customer::query()->where(['mobile' => $request->mobile, 'country_id' => $request->country_id])->first();

        if ($customer)
            $customer->update($request->all());

        if (!$customer)
            event(new Registered($customer = $this->create($request->all())));

        if ($customer && $customer->customerSMS->count() > 3)
            return response()->api(ERROR_RESPONSE, trans('api_text.limitSMSError'), []);

//        $this->SMS->sendSMS($request->header('App-Code'), $customer);
//
//        CustomerSMS::create([
//            'customer_id' => $customer->id
//            , 'mobile' => $customer->country_code . $customer->mobile
//            , 'sms_date' => date('Y-m-d')
//            , 'status' => 1
//        ]);


        return response()->api(SUCCESS_RESPONSE, trans('lang.successfully_logged_in'),  [
            'auth' => new CustomerResource($customer),
        ]);

    }


    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'mobile' => 'required|numeric',
            'country_id' => 'required',
            'device_token' => 'required',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param array $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $data['verify_code'] = rand(pow(10, 4 - 1), pow(10, 4) - 1);

        $customer = Customer::create($data);

        CustomerAddresses::create([
            'customer_id' => $customer->id
            , 'name' => trans('api_text.home')
            , 'icon' => 'home.png'
            , 'status' => 1
        ]);
        CustomerAddresses::create([
            'customer_id' => $customer->id
            , 'name' => trans('api_text.work')
            , 'icon' => 'work.png'
            , 'status' => 1
        ]);
        return $customer;

    }

    /**
     * Get the guard to be used during registration.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    public function guard()
    {
        return Auth::guard(CUSTOMER_GUARD);
    }
}
