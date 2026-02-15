<?php

namespace App\Exports\Admin;

use App\Category;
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

class ItemExcelImport implements ToCollection
{
    /**
     * @inheritDoc
     */


    public function collection (Collection $rows)
    {


        $data=[];

        for($i = 1;$i < count($rows);$i++)
        {

        array_push($data,[
           'sub_category_id' =>$rows[$i][0],
           'category_id' =>$rows[$i][1],
           'name' =>json_encode(collect(['ar'=>$rows[$i][2],'en'=>$rows[$i][3]])->toArray()),
           'image_link' =>$rows[$i][4],
           'barcode' =>$rows[$i][5],
            'country_id'=>auth()->user()->current_country,
            'active'=>1

        ]);

    }

        $cols = $rows->count();

        $limit = 65000; // Mysql placeholder limit ...


     collect($data)->chunk( floor($limit / $cols) )
            ->each(function($calls) {

                Item::insert(collect($calls)->toArray());

            });



    }


}
