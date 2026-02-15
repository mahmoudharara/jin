<?php

namespace Modules\Admin\Http\Controllers;


use App\Promo;
use Illuminate\Http\Request;

use Modules\Admin\Repositories\PromoRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class PromoController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var PromoRepository
     */
    protected $repository = PromoRepository::class;


    protected $model = Promo::class;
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
        return trans('admin.promo');
    }

}
