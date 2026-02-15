<?php

namespace Modules\Admin\Http\Controllers;


use App\Country;
use App\Exports\Admin\ItemPriceImport;
use App\Items;
use App\Language;
use App\Locations;
use App\StoreItemTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\Repositories\CategoryRepository;
use Modules\Admin\Repositories\CountryRepository;
use Modules\Admin\Repositories\ItemRepository;
use Modules\Admin\Repositories\StoreRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class StoreController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var CountryRepository
     */
    protected $repository = StoreRepository::class;

    /**
     * endpoint's model.
     * @author WeSSaM
     * @var CountryRepository
     */
    protected $model = Locations::class;
    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * @param Request $request
     * @return mixed
     * @throws \Illuminate\Validation\ValidationException
     */
    public function uplodRandomAmount(Request $request)
    {

        $this->validate($request, [
            'amount' => 'required',
            'location_id' => 'required',


        ], [
            'amount.required' => 'الرجاء ادخال الاجمالي',
            'location_id.required' => 'الرجاء تحديد منطقة'

        ]);

        $items = Items::where('country_id', auth()->user()->current_country)->get();

        foreach ($items as $item) {

            if ($item)
                $array[] = StoreItemTransactions::updateOrCreate(
                    ['item_id' => $item->id, 'location_id' => $request->location_id],
                    ['transaction_type_id' => 4, 'amount' => $request->amount, 'note' => 'تم اضافتة من قبل المضيف التلقائي', 'item_id' => $item->id, 'location_id' => $request->location_id]
                );

        }
        $tranactios = \App\StoreItemTransactions::get()->groupBy(['item_id', 'location_id']);

        foreach ($tranactios as $tranaction) {

            foreach ($tranaction as $trns) {

                $d = collect($trns)->whereIn('transaction_type_id', [2, 6, 7, 9, 10])->sum('amount');
                $a = collect($trns)->whereIn('transaction_type_id', [3, 4, 5, 8, 11])->sum('amount');

                \App\StoreItem::updateOrCreate(
                    ['item_id' => $trns[0]->item_id, 'location_id' => $trns[0]->location_id],
                    ['amount' => $a - $d]
                );
            }

        }

        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully'));
    }

    /**
     * @author null
     *
     */
    public function uploadItemPrice(Request $request)
    {
//        dd($request->all());
//        |mimes:xlsx
//        'file' => 'required',
//
//
        $validator = Validator::make(
            [
                'location_id'=>$request->location_id,
                'file' => $request->file,
                'extension' => strtolower($request->file->getClientOriginalExtension()),

            ],
            [
                'location_id' => 'required',
                'file' => 'required',
                'extension' => 'required|in:xlsx,xls',

            ],
            [
                'location_id.required' => 'الرجاء تحديد منطقة',
                'file.required' => 'الرجاء ادخال ملف ',
               'extension.required' => 'صيغة الملف اكسل فقط ',
                'extension.in' => 'صيغة الملف اكسل فقط ',

            ]



        )->validate();
        $response = Storage::disk('public')->put('excel' . '\\' . auth()->user()->current_country, $request->file);

        Excel::import(new ItemPriceImport(), $response, 'public');
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully'));
//        dd($request->all());
    }

    public static function getModelName()
    {
        return trans('admin.store');
    }


}
