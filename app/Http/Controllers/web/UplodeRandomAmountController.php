<?php

namespace App\Http\Controllers\web;

use App\Exports\Admin\ItemPriceImport;
use App\Items;
use App\ItemsPrice;
use App\Locations;
use App\Repositories\Units\IUnitsRepository;
use App\StoreItemTransactions;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;


class UplodeRandomAmountController extends Controller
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
        return view('Admin.random_item_amount', ['locations' => $array]);
    }

    public function store(Request $request)
    {

        $this->validate($request, [

            'amount' => 'required',
            'location_id' => 'required',


        ], [

            'location_id.required' => 'الرجاء تحديد منطقة',
            'amount.required' => 'الرجاء الكمية'

        ]);
        $items = Items::where('country_id', auth()->user()->current_country)->where('active', 1)->get();

        foreach ($items as $item) {

            if ($item)
                $array[] = StoreItemTransactions::updateOrCreate(
                    ['item_id' => $item->id, 'location_id' => $request->location_id],
                    ['transaction_type_id' => 4, 'amount' =>$request->amount, 'note' =>'تم اضافتة من قبل المضيف التلقائي', 'item_id' => $item->id, 'location_id' => $request->location_id]
                );


        }
        return redirect()->route('uplode-random-amount.all')->with('success', 'تمت عملية الاضافة بنجاح');

//        dd($request->all());
    }


}
