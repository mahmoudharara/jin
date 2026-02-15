<?php


namespace Modules\API\Http\Controllers;


use App\Country;


use App\Items;
use App\SubCategory;
use Illuminate\Http\Request;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Http\Resources\SubCategoryResource;
use Modules\API\Repositories\ItemRepository;
use Modules\API\Repositories\LocationRepository;
use Modules\API\Repositories\MarketRepository;
use Modules\API\Repositories\WorkingTimeRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\Api\BaseRepository;


/**
 * Class ItemController
 * @author
 */
class MarketController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var LocationRepository
     */
    protected $repository = MarketRepository::class;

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
        return trans('admin.working_time');
    }

    public function index()
    {

        $model = $this->__getRepository()->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }

    public function indexAdditionalData($data = [])
    {
        $data = new SubCategoryResource(SubCategory::find(request()->sub_category_id));
        return $data;
    }


}
