<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\OrdersExportAddress;

class MultipleInvoice implements WithMultipleSheets
{
    use Exportable;

    protected $areas,$date;

    public function __construct($date,$areas)
    {
        $this->areas = $areas;
        $this->date = $date;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];
        if(is_null($this->areas)){
            $sheets[] = new OrdersExport($this->date, $this->areas);

        }else{
            foreach ($this->areas as $key=>$value) {
                $sheets[] = new OrdersExport($this->date, $value);
            }
        }


        return $sheets;
    }
}
