<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use App\ItemsPrice;
use App\CustomerAddresses;
use App\StoreItemTransactions;
use App\AppsModel;
use App\Country;
use App\Locations;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $language = $request->header('Accept-Language');

        $country = Country::where('id', $request->country_id)->first();
        if($country['p_lang'] == $language){
            $name = 'name_ar';
            $image_name = 'image_ar';
            $details = 'details_ar';
            $unit_name = 'unit_name_ar';
        }else{
            $name = 'name_tr';
            $image_name = 'image_tr';
            $details = 'details_tr';
            $unit_name= 'unit_name_ar';
        }
        $price = $this['price'];
        $discount_price = $this['discount_price'];
        $remind = 1;
        if (isset($request->location_id) && $request->location_id != 0) {
            $customerAddresses = CustomerAddresses::find($request->location_id);
            $locationsDatas = Locations::where('id',$customerAddresses->location_id)->first();
            $location_id = $locationsDatas->id;
            if($locationsDatas->parent_id != 0){
                $location_id = $locationsDatas->parent_id;
            }
            //$location_id = $customerAddresses->location_id;
        } else {
            $location_id = 5;
        }
        $ItemsPrice = ItemsPrice::where('item_id', $this['id'])->where('location_id', $location_id)->first();
        if ($ItemsPrice) {
             $price = $ItemsPrice['price'];
            $discount_price = $ItemsPrice['discount_price'];
        }
        $imports = StoreItemTransactions::where('item_id', $this['id'])->whereHas('transactions', function ($query) use ($location_id) {
            $query->where('type', 2);
        })->where('location_id', $location_id)->sum('amount');
        $exports = StoreItemTransactions::where('item_id', $this['id'])->whereHas('transactions', function ($query) use ($location_id) {
            $query->where('type', 1);
        })->where('location_id', $location_id)->sum('amount');
        $remind = $imports - $exports;


        return [
            'id' => $this['id'],
            'name' => $this->$name,
            'image' => $this['image'],
            'details' => $this->$details,
            'price' => $price,
            'discount_price' => $discount_price,
//            'quantity' => $this['quantity'],
            'highest_quantity' => $this['highest_quantity'],
            'category_name' =>$this->category->$name,
            'units_name' => $this->$unit_name ,
            'amount_increase' => "1",
            'features_image' => $this->features_data->$image_name ,
            'fav_status' => $this['fav_status'],
            'quantity' => (string)$remind,
            'location_id' => $request->location_id,
            'category' => $this['category'] ?? '',


        ];
    }
}
