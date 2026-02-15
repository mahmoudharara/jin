<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\OrdersItemsReportExport;

class MultipleOrdersItems implements WithMultipleSheets
{
    use Exportable;

    protected $areas,$date,$customerType;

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
            $sheets[] = new OrdersItemsReportExport($this->date, $this->areas,$this->customerType);

        }else{
            foreach ($this->areas as $key=>$value) {
                $sheets[] = new OrdersItemsReportExport($this->date, $value,$this->customerType);
            }
        }


        return $sheets;
    }
}
