<?php

namespace App\Exports;


use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Units;

class UnitsReportExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $units =  Units::all();
        return view('Admin.Reports.Exports.units', [
            'units' => $units
        ]);
    }
}
