<?php

namespace Modules\Admin\Http\Controllers;


use Modules\Admin\Repositories\SliderRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class SliderController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var SliderRepository
     */
    protected $repository = SliderRepository::class;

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
        return trans('admin.slider');
    }
}
