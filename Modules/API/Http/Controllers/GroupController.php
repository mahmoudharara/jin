<?php


namespace Modules\API\Http\Controllers;

use App\Items;

use Illuminate\Http\Request;

use Modules\API\Http\Resources\ItemResource;
use Modules\API\Repositories\BrandRepository;
use Modules\API\Repositories\GroupRepository;
use Modules\API\Repositories\LocationRepository;
use Modules\API\Repositories\OrderRepository;
use Modules\API\Repositories\WorkingTimeRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;


/**
 * Class OrderController
 * @author
 */
class GroupController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var LocationRepository
     */
    protected $repository = GroupRepository::class;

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
        return trans('admin.group');
    }


    public function index()
    {
        $model = $this->__getRepository()->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }

    public function show($id)
    {

        $model = $this->__getRepository()->find($id);
        $resource = $this->__getRepository()->getResource();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), (new $resource($model))->serializeForEdit(request()), $this->showAdditionalData());
    }

}
