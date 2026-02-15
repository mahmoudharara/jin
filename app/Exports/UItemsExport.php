<?php

namespace App\Exports;

use App\Items;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class UItemsExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $duplicates = \Illuminate\Support\Facades\DB::select("SELECT id, name_ar,name_tr, items.barcode
FROM items
INNER JOIN(
SELECT barcode
FROM items
GROUP BY barcode
HAVING COUNT(barcode) >1
)temp ON items.barcode= temp.barcode;");

        return view('Admin.Reports.Exports.Uitems', [
            'items' => $duplicates
        ]);

    }
}
