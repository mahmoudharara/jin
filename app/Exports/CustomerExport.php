<?php

namespace App\Exports;



use App\Customer;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;

class CustomerExport implements FromQuery
{
    use Exportable;

    public function query()
    {
        return Customer::select('mobile',DB::raw("CONCAT(first_name, ' ', last_name)"));
    }
}
