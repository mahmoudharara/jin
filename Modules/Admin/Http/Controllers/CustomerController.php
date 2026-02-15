<?php

namespace Modules\Admin\Http\Controllers;

use App\Places;
use Illuminate\Http\Request;
use Modules\Admin\Repositories\CustomerRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class CustomerController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var CustomerRepository
     */
    protected $repository = CustomerRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.customer');
    }


    /**
     * append extra data to show json response
     * default is empty array
     * You can overwrite this function in child controller
     *
     * @param array $data
     * @return array
     * @author WeSSaM
     */
    public function showAdditionalData($data = [])
    {
        return [
            'places' => Places::query()->select(['id', 'name_ar', 'name_en', 'name_tr'])->get()
        ];
    }




}
