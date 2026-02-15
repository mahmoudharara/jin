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
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithCustomChunkSize;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMappedCells;
use Maatwebsite\Excel\Concerns\WithTitle;
use Modules\Admin\Entities\Item;

class SulalaItemImport implements ToCollection
{
    /**
     * @inheritDoc
     */


    public function collection (Collection $rows)
    {


        $data=[];
        DB::table('sulala_items')->delete();
        for($i = 1;$i < count($rows);$i++)
        {

        array_push($data,[
           'barcode' =>$rows[$i][1],
           'unit' =>$rows[$i][4],
           'fam_code' =>$rows[$i][6],
           'price' =>$rows[$i][18],
           'quantity' =>$rows[$i][19],

        ]);

    }
        $cols = $rows->count();

        $limit = 65000; // Mysql placeholder limit ...


        collect($data)->chunk( floor($limit / $cols) )
            ->each(function($calls) {

                DB::table('sulala_items')->insert( collect($calls)->toArray());
            });


    }


}
