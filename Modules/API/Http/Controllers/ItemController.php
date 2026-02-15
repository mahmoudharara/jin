<?php


namespace Modules\API\Http\Controllers;


use App\Country;


use App\Exports\Admin\SulalaItemImport;
use App\Items;
use App\Locations;
use App\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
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
    protected $repository = ItemRepository::class;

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
        $model = new ItemResource($model);
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, []);
    }

    public function keyword(Request $request)
    {
          $data=$this->repositoryInstance->getQuery()->searchApi($request)->active()->take(10)->get();

        $model =  collect( (ItemResource::collection($data))->toArray($request))->pluck('locale_name')->toArray();

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, []);
    }


    public function search(Request $request)
    {
        $location=  Locations::find($request->header('location_id'));
        $request->request->add(['error_coefficient'=>optional($location)->error_coefficient,
            'connect_with_sulala_moll'=>(bool)optional($location)->connect_with_sulala_moll,
        ]);

        $models = $this->__getRepository()->all();


        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $models, []);
//        $model =   $this->repositoryInstance->getQuery()->searchApi($request)->active()->all();
//        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, []);
    }

    public function sulalaItemsImport(Request $request){
        try {
            $validator = Validator::make(
                [
                    'file' => $request->file,

                ],
                [
                    'file' => 'required',


                ],
                [
                    'file.required' => 'الرجاء ادخال ملف ',
                    'extension.required' => 'صيغة الملف اكسل فقط ',
                    'extension.in' => 'صيغة الملف اكسل فقط ',

                ]



            )->validate();


            $response = Storage::disk('public')->put('excel' . '\\' . 17, $request->file);

            Excel::import(new SulalaItemImport(), $response, 'public');


            return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully'));
        }catch (\Exception $exception){
           throw new \Exception((trans('lang.server_error')));

        }

    }



}
