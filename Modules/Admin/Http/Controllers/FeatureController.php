<?php

namespace Modules\Admin\Http\Controllers;


use App\Repositories\Features\FeaturesRepository;
use Modules\Admin\Http\Requests\FeatureRequest;
use Modules\Admin\Repositories\FeatureRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class FeatureController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var FeaturesRepository
     */
    protected $repository = FeatureRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = FeatureRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.feature');
    }
}
