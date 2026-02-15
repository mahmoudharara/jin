<?php

namespace Modules\Admin\Http\Controllers;

use Modules\Admin\Repositories\CategoryRepository;
use Modules\Admin\Repositories\LanguageRepository;

use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class LanguageController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var LanguageRepository
     */
    protected $repository = LanguageRepository::class;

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
        return trans('admin.language');
    }

    /**
     * fetch all resources
     *
     * @return mixed
     * @author WeSSaM
     */
    public function index()
    {
        $model = $this->__getRepository()->all();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model);
    }
}
