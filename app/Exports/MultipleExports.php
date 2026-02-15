<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\OrdersExportAddress;

class MultipleExports implements WithMultipleSheets
{
    use Exportable;

    protected $times,$date,$customerType;

    public function __construct($date,$areas,$customerType)
    {
        $this->areas = $areas;
        $this->date = $date;
        $this->customerType = $customerType;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];
        if(is_null($this->areas)){
            $sheets[] = new OrdersExportAddress($this->date, $this->areas, $this->customerType);
        }else{
            foreach ($this->areas as $key=>$value) {
                $sheets[] = new OrdersExportAddress($this->date, $this->areas[$key], $this->customerType);
            }
        }

        return $sheets;
    }
}
