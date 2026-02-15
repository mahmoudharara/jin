<?php

namespace App\Exports\Admin;

use App\CustomerAddresses;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class CustomersExport implements FromView
{
    /**
     * @return \Illuminate\Support\Collection
     */

    private $customers;
    public function __construct($customers)
    {
        $this->customers = $customers;

    }


    public function view(): View
    {
//        dd($this->orders);
        return view('reports.excel.customers', [
            'customers' => $this->customers,
        ]);

    }


}
