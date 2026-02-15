<?php

namespace App\Exports\Admin;

use App\CustomerAddresses;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class OrdersExport implements FromView
{
    /**
     * @return \Illuminate\Support\Collection
     */

    private $orders;
    public function __construct($orders)
    {
        $this->orders = $orders;

    }


    public function view(): View
    {
//        dd($this->orders);
        return view('reports.excel.orders', [
            'orders' => $this->orders,
        ]);

    }


}
