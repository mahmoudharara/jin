<?php

namespace App\Http\Controllers\web;

use App\Exports\Admin\ItemPriceImport;
use App\Locations;
use App\Repositories\Units\IUnitsRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;


class UplodeItemPriceController extends Controller
{


    public function __construct()
    {

    }

    public function index()
    {
        $locations = Locations::where('country_id', auth()->user()->current_country)->get();
        $array = [];
        if (is_array(json_decode(auth()->user()->locations)) && auth()->user()->role_id != 4 && auth()->user()->role_id != 5) {
            foreach ($locations as $location) {
                if (in_array($location->id, json_decode(auth()->user()->locations))) {
                    array_push($array, $location);
                }
            };
        } else {
            $array = $locations;
        }
        return view('Admin.uplode_item_price', ['locations' => $array]);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:xlsx',
            'location_id' => 'required',


        ], [
            'file.required' => 'الرجاء ادخال ملف ',
            'file.mimes' => 'صيغة الملف اكسل فقط ',
            'location_id.required' => 'الرجاء تحديد منطقة'

        ]);
        $response = Storage::disk('public')->put('excel' . '\\' . auth()->user()->current_country, $request->file);
        Excel::import(new ItemPriceImport(), $response, 'public');
        return redirect()->route('uplode-item.all')->with('success', 'تمت عملية رفع وتعديل الملف بنجاح');
//        dd($request->all());
    }


}
