<?php

namespace Modules\Admin\Http\Controllers;


use App\Country;
use App\DeliveryTeam;
use App\Language;
use Illuminate\Http\Request;
use Modules\Admin\Http\Requests\DeliveryRequest;
use Modules\Admin\Repositories\CategoryRepository;
use Modules\Admin\Repositories\CountryRepository;
use Modules\Admin\Repositories\DeliveryRepository;
use Modules\Admin\Repositories\ItemRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class DeliveryController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var DeliveryRepository
     */
    protected $repository = DeliveryRepository::class;


    protected $model = DeliveryTeam::class;
    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = DeliveryRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.delivery');
    }


}
