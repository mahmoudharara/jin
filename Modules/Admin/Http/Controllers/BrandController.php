<?php

namespace Modules\Admin\Http\Controllers;


use App\Repositories\Features\FeaturesRepository;
use Modules\Admin\Http\Requests\BrandRequest;
use Modules\Admin\Repositories\BrandRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class BrandController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var BrandRepository
     */
    protected $repository = BrandRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BrandRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.brand');
    }
}
