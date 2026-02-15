<?php

namespace App\Exports\Admin;

use App\CustomerAddresses;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class PurchasesExport implements FromView
{
    /**
     * @return \Illuminate\Support\Collection
     */

    private $items;
    public function __construct($purchases)
    {
        $this->purchases = $purchases;

    }


    public function view(): View
    {
//        dd($this->orders);
        return view('reports.excel.purchases', [
            'purchases' => $this->purchases,
        ]);

    }


}
