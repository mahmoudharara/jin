<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Items;


class ItemsReportExport implements FromView
{


    public function view(): View
    {
        $items =  Items::OrderBy('ordered','asc')->with('category')->get();
        return view('Admin.Reports.Exports.items', [
            'items' => $items
        ]);
    }


}
