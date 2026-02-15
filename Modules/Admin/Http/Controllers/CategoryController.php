<?php

namespace Modules\Admin\Http\Controllers;

use App\Exports\Admin\SubCategoryImport;
use App\Exports\Admin\SulalaItemImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\Repositories\CategoryRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class CategoryController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var CategoryRepository
     */
    protected $repository = CategoryRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.category');
    }

    public function subCategoryImport(Request $request){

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

        $response = Storage::disk('public')->put('excel' . '\\' . auth()->user()->current_country, $request->file);

        Excel::import(new SubCategoryImport(), $response, 'public');


        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully'));
    }


}
