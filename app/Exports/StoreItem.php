<?php

namespace App\Exports;


use App\Customer;
use App\StoreItemTransactions;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;

class StoreItem implements FromCollection
{
    use Exportable;

//    public function collection()
//    {
//
////         dd($data);
//        $array = [];
//        foreach ($data as $arr) {
//            array_push($array, ['name' => $arr['Items']->name_ar]);
//
//        }
//        return collect($array);
//
//    }
    public function collection()
    {
        $data = StoreItemTransactions::where('transaction_type_id', 4)->where('price',0)->with('Items.category')->get();
                $array = [];
        foreach ($data as $arr) {
            array_push($array, [
                'name' => $arr['Items']->name_ar . '' . '(' . $arr['Items']->unit_name_ar . ')',
                'category' => $arr['Items']['category']->name_ar,
                'price' => $arr->price,
                'amount' => $arr->amount,
                'total' => ($arr->price * $arr->amount) ?? 0,
            ]);

        }
        return collect($array);

    }

}
