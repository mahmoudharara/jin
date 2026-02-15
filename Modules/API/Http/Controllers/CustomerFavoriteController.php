<?php


namespace Modules\API\Http\Controllers;


use Modules\API\Repositories\CustomerFavoriteRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;


/**
 * Class CustomerFavoriteController
 * @package Modules\API\Http\Controllers
 */
class CustomerFavoriteController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var CustomerFavoriteRepository
     */
    protected $repository = CustomerFavoriteRepository::class;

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
        return trans('admin.favorite');
    }

    public function index()
    {
        $model = $this->__getRepository()->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }




}
