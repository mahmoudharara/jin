<?php

namespace Modules\Admin\Http\Controllers;


use App\Exports\Admin\ItemPriceImport;
use App\Exports\Admin\SulalaItemImport;
use App\Locations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\Entities\StoreItem;
use Modules\Admin\Http\Resources\PlaceResource;
use Modules\Admin\Repositories\StoreItemRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

//use App\StoreItem;

class StoreItemController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var StoreItemRepository
     */
    protected $repository = StoreItemRepository::class;

    /**
     * endpoint's model.
     * @author WeSSaM
     * @var StoreItemRepository
     */
    protected $model = StoreItem::class;
    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;


    public function index()
    {
        $model = $this->__getRepository()->all();

//        dd($model);
        $location = (new PlaceResource(Locations::find(request()->location_id)))->serializeForFind(request());
         return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $location);
    }


    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.store');
    }

    public function sulalaItemsImport(Request $request){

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
    }

}
