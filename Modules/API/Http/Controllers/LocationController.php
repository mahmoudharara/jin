<?php


namespace Modules\API\Http\Controllers;


use App\Country;




use Modules\API\Repositories\LocationRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;



/**
 * Class LocationController
 * @author
 */
class LocationController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var LocationRepository
     */
    protected $repository = LocationRepository::class;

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
        return trans('admin.location');
    }

    /**
     * fetch all resources
     *
     * @return mixed
     * @author WeSSaM
     */
    public function index()
    {
        $model = $this->__getRepository()->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }



}
