<?php


namespace Modules\API\Http\Controllers;


use Modules\API\Repositories\CustomerFavoriteRepository;
use Modules\API\Repositories\CustomerNotificationRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;


/**
 * Class CustomerNotificationController
 * @package Modules\API\Http\Controllers
 */
class CustomerNotificationController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var CustomerFavoriteRepository
     */
    protected $repository = CustomerNotificationRepository::class;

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
        return trans('admin.notification');
    }





}
