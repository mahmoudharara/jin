<?php


namespace Modules\API\Http\Controllers\v1;


use App\Country;


use App\Locations;
use Illuminate\Support\Facades\Config;

use Illuminate\Support\Facades\Request;
use Modules\API\Http\Resources\CountryResource;
use Modules\API\Repositories\CategoryRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\Api\BaseRepository;


/**
 * Class CategoryController
 * @author
 */
class CategoryController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var CategoryRepository
     */
    protected $repository = \Modules\API\Repositories\v1\CategoryRepository::class;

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
        return trans('admin.category');
    }


    public function index()
    {
        $model = $this->__getRepository()->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }

    public function show($id)
    {
        $location_id = \request('location_id') ?? null;
        $location = Locations::find($location_id);

        $model = $this->__getRepository()->find($id);
        $resource = $this->__getRepository()->getResource();


        if ($location && $location->connect_with_arp && $location->branch_id_arp != null) {
            \request()->request->add(['branch_id_arp' => $location->branch_id_arp]);
            $resourceInstance = (new $resource($model))->serializeForErp(request());
        } else {
            $resourceInstance = (new $resource($model))->serializeForEdit(request());
        }


        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $resourceInstance, $this->showAdditionalData());
    }


}
