<?php

namespace App\Exports\Admin;

use App\CustomerAddresses;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class SalesExport implements FromView
{
    /**
     * @return \Illuminate\Support\Collection
     */

    private $items;
    public function __construct($items)
    {
        $this->items = $items;

    }


    public function view(): View
    {
//        dd($this->orders);
        return view('reports.excel.sales', [
            'items' => $this->items,
        ]);

    }


}
