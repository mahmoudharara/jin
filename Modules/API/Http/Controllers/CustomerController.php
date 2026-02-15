<?php


namespace Modules\API\Http\Controllers;


use App\Country;


use App\Customer;
use Illuminate\Http\Request;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Providers\SMSServiceProvider;
use Modules\API\Repositories\CustomerAddressRepository;
use Modules\API\Repositories\CustomerRepository;
use Modules\API\Repositories\LocationRepository;
use Modules\API\Repositories\WorkingTimeRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\FirestoreRepository;


/**
 * Class CustomerController
 * @author
 */
class CustomerController extends BaseEndpoint
{
    private $SMS;

    public function __construct()
    {
        $this->SMS = new SMSServiceProvider();
        parent::__construct();
    }


    /**
     * endpoint's repo.
     * @author
     * @var LocationRepository
     */
    protected $repository = CustomerRepository::class;

    /**
     * endpoint's request
     * .
     * @author
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author
     */
    public static function getModelName()
    {
        return trans('admin.working_time');
    }

    /**
     * update the status of resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function refreshToken(Request $request)
    {

        $model = Customer::findOrFail(auth_customer()->id);

        $model->update([
            'device_token' => $request->header('Device-Token')
        ]);
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), new CustomerResource($model->refresh()), []);


    }

    /**
     * update resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function newUpdate(Request $request)
    {
        $customer = Customer::find(auth_customer()->id);
        $date['mobile_update'] = false;
        if ($request->new_mobile && $request->new_mobile != $customer['mobile']) {
            $customer['verify_code'] = rand(pow(10, 4 - 1), pow(10, 4) - 1);
            $request['verify_code'] = $customer['verify_code'];
            $date['mobile_update'] = true;
//            $this->SMS->sendSMS($request->header('App-Code'), $customer);
        }
        $customer->update($request->all());

        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]), new CustomerResource($customer),$date);
    }

    /**
     * update resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function updateMobile(Request $request)
    {
        $customer = Customer::find(auth_customer()->id);
        if ($request['verify_code'] != $customer['verify_code'])
            return response()->api(USER_NOT_FOUND, trans('lang.error_code'), []);

        $customer->update([
            'mobile' => $customer['new_mobile']
        ]);
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]),  new CustomerResource($customer));
    }


}
