<?php

namespace Modules\Admin\Http\Controllers;


use App\Repositories\Features\FeaturesRepository;
use Modules\Admin\Repositories\BrandRepository;
use Modules\Admin\Repositories\OfferSliderRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class OfferSliderController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var OfferSliderRepository
     */
    protected $repository = OfferSliderRepository::class;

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
        return trans('admin.offerSlider');
    }
}
