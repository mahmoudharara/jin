<?php

namespace App\Exports\Admin;

use App\CustomerAddresses;
use App\Items;
use App\ItemsPrice;
use App\Locations;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMappedCells;
use Maatwebsite\Excel\Concerns\WithTitle;
use Modules\Admin\Entities\Item;

class ItemCreateImport implements ToModel
{
    /**
     * @inheritDoc
     */


    public function model(array $row)
    {
        $item=Item::where('barcode',$row[0])->first();

        $name['ar'] = $row[1] ;
        $unit['ar'] = $row[3] ;

        if (isset($row[2])&&!isset($item))
            return Item::create([
                'barcode' => $row[0],
                'name'=>$name,
                'price' => $row[2],
                'unit'=>$unit,

            ]);
        // TODO: Implement model() method.
    }
}
