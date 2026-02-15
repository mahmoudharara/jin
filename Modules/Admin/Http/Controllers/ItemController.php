<?php

namespace Modules\Admin\Http\Controllers;

use App\Exports\Admin\ItemExcelImport;
use Illuminate\Support\Facades\Validator;
use App\Exports\Admin\ItemCreateExport;
use App\Exports\Admin\ItemCreateImport;
use App\Exports\Admin\ItemImport;
use App\Exports\Admin\ItemPriceImport;
use App\Market;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\Entities\ActiveItem;
use Modules\Admin\Entities\Item;
use Modules\Admin\Http\Requests\ItemRequest;
use Modules\Admin\Http\Resources\ItemResource;
use Modules\Admin\Http\Resources\MarketItemResource;
use Modules\Admin\Repositories\ItemRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class ItemController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var ItemRepository
     */
    protected $repository = ItemRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = ItemRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.item');
    }

    /**
     * @param $id
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function preview($id, Request $request)
    {
        $resource = $this->repositoryInstance->find($id);
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), (new ItemResource($resource))->serializeForPreview($request));
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function groupItems(Request $request)
    {
        $this->repositoryInstance->setModel(ActiveItem::class);
        return parent::index();
    }

    /**
     * @param $id
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function marketSubCategory($id, Request $request)
    {

//dd(Market::where('sub_category_id',$id)->orderBy('ordered')->get());
        $resource = MarketItemResource::collection(Market::where('sub_category_id', $id)->orderBy('ordered')->whereHas('item')->get())->toArray($request);
//        dd($resource);
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $resource);
    }

    public function order(Request $request)
    {

        if (!(isset($request->list) && count($request->list) > 0))
            throw new \Exception(trans('lang.empty_list'));

        collect($request->list)->map(function ($item, $index) use ($request) {
//            $this->repositoryInstance->getQuery()->where('id', $item['id'])->update([$this->orderingAttribute => $index]);

            Market::where('sub_category_id', $request->sub_category_id)->where('item_id', $item['id'])->update(['ordered' => $index]);
        });
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]));
    }

    public function updateTableInput(Request $request, $id)
    {
       $model= Item::find($id);
        $model->update($request->all());
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully'),$model);

    }
    public function excelCreateItem(Request $request){
        try {
            $response = Storage::disk('public')->put('excel' . '\\' . auth()->user()->current_country, $request->file);



            Excel::import(new ItemCreateImport(), $response, 'public');

            return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully'));
        }catch (\Exception $exception){

        }

    }

    public function itemImport(Request $request){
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

            ]);

            $response = Storage::disk('public')->put('excel' . '\\' . auth()->user()->current_country, $request->file);



            Excel::import(new ItemExcelImport(), $response, 'public');

            return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully'));


    }
}
