<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use App\ItemsPrice;
use App\CustomerAddresses;
use App\StoreItemTransactions;

class StoreItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $price = $this['price'];

        $discount_price = $this['discount_price'];
        $remind = 1;
        $location_id  = $request->location_id;
        $ItemsPrice = ItemsPrice::where('item_id', $this['id'])->where('location_id', $location_id)->first();
        if ($ItemsPrice) {
//                $price = $ItemsPrice['price'];
            $discount_price = $ItemsPrice['discount_price'];
        }
        $wared = StoreItemTransactions::where('item_id', $this['id'])->whereHas('transactions', function ($query) use ($location_id) {
            $query->where('type', 2);
        })->where('location_id', $location_id)->sum('amount');
        $sader = StoreItemTransactions::where('item_id', $this['id'])->whereHas('transactions', function ($query) use ($location_id) {
            $query->where('type', 1);
        })->where('location_id', $location_id)->sum('amount');
        $remind = $wared - $sader;


        return [
            'id' => $this['id'],
            'name' => $this['name_ar'],
            'image' => $this['image'],
            'details' => $this['details'],

            'price' => $price,
            'discount_price' => $discount_price,
//            'quantity' => $this['quantity'],
            'highest_quantity' => $this['highest_quantity'],
            'category_name' => $this['category_name'],
            'units_name' => $this['unit_name_ar'],
            'amount_increase' => $this['amount_increase'],
            'features_name' => $this['features_name'],
            'fav_status' => $this['fav_status'],
            'active' => $this['active'],
            'quantity' => (string)$remind,
            'location_id' => $request->location_id,
            'category' => $this['category'] ,
            'store_item_transactions_count' => $this['store_item_transactions_count'],
            'StoreItemTransactions' => $this['StoreItemTransactions'] ,
            'units_data' => $this['units_data'] ,
            'limit_store_buy' => $this['limit_store_buy'] ,
            'sales' => $this['sales']  ?? 0,

        ];
    }
}
