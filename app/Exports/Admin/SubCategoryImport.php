<?php

namespace App\Exports\Admin;

use App\Category;
use App\CustomerAddresses;
use App\Items;
use App\ItemsPrice;
use App\Locations;
use App\Orders;
use App\SubCategory;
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

class SubCategoryImport implements ToCollection
{
    /**
     * @inheritDoc
     */


    public function collection(collection $rows)
    {
        $data=[];
        for($i = 1;$i < count($rows);$i++)
        {
         $category=Category::where('name->en',$rows[$i][2])->first();

         if ($category){
             SubCategory::create([
                 'name'=>['ar'=>$rows[$i][1],$rows[$i][0]],
                 'category_id'=>$category->id,
             ]);
         }

        }



        // TODO: Implement model() method.
    }
}
