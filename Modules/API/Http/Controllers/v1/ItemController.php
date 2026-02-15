<?php


namespace Modules\API\Http\Controllers\v1;


use App\Country;


use App\Items;
use App\SubCategory;
use Illuminate\Http\Request;
use Modules\API\Http\Resources\ItemResource;
use Modules\API\Http\Resources\SubCategoryResource;
use Modules\API\Repositories\ItemRepository;
use Modules\API\Repositories\LocationRepository;
use Modules\API\Repositories\WorkingTimeRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\Api\BaseRepository;


/**
 * Class ItemController
 * @author
 */
class ItemController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var LocationRepository
     */
    protected $repository = \Modules\API\Repositories\v1\ItemRepository::class;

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



    public function show($id)
    {
        $model = (new BaseRepository())->setModel(Items::class)->find($id);
        $model = new \Modules\API\Http\Resources\v1\ItemResource($model);
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, []);
    }

    public function keyword(Request $request)
    {
          $data=$this->repositoryInstance->getQuery()->searchApi($request)->active()->take(10)->get();

        $model =  collect( (\Modules\API\Http\Resources\v1\ItemResource::collection($data))->toArray($request))->pluck('locale_name')->toArray();

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, []);
    }


    public function search(Request $request)
    {

        $model = $this->__getRepository()->all();

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, []);
//        $model =   $this->repositoryInstance->getQuery()->searchApi($request)->active()->all();
//        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, []);
    }





}
