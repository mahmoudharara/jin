<?php

namespace App\Exports\Admin;

use App\CustomerAddresses;
use App\Items;
use App\ItemsPrice;
use App\Locations;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMappedCells;
use Maatwebsite\Excel\Concerns\WithTitle;

class ItemPriceImport implements ToCollection
{
    /**
     * @inheritDoc
     */
    public function collection(Collection $collection)
    {


        $location_id = \request('location_id');

        $country_id = auth()->user()->current_country;
        $array = [];

        foreach ($collection as $row) {
            $item = Items::where('barcode', $row[0])->where('country_id', $country_id)->whereNotNull('barcode')->first();

            if ($item) {
                $array[] = ItemsPrice::updateOrCreate(
                    ['item_id' => $item->id, 'location_id' => $location_id],
                    ['price' => $row[1], 'discount_price' => $row[2] ?? null, 'item_id' => $item->id, 'location_id' => $location_id]
                );

                if (\request('store_default'))
                    $item->update(['price' => $row[1], 'discount_price' => $row[2] ?? null]);

            }
        }

 return $array ;
    }

//    public function mapping(): array
//    {
//        return [
//            'location_id'  => 'B1',
//            'country_id' => 'E1',
//        ];
//    }

}
