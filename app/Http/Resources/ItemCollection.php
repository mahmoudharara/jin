<?php

namespace App\Http\Resources;


use Carbon\Carbon;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use App\ItemsPrice;
use App\CustomerAddresses;
use App\StoreItemTransactions;
use App\AppsModel;
use App\Locations;
use App\Country;

class ItemCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $language = $request->header('Accept-Language');
        $customerAddresses = $request->customerAddresses;
//        dd($customerAddresses);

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
        $location_id = 0;

        if ($customerAddresses) {
            //$customerAddresses = CustomerAddresses::find($request->location_id);
            $locationsDatas = Locations::where('id',$customerAddresses->location_id)->first();
            $location_id = $locationsDatas->id;
            if($locationsDatas->parent_id != 0){
                $location_id = $locationsDatas->parent_id;
            }
            //$location_id = $customerAddresses->location_id;

        }

       return [
            'data' => $this->collection->map(function($data) use($name,$details,$unit_name,$image_name,$location_id,$customerAddresses){
                  if ($data['itemMarket']){
                $price = $data['itemMarket']->price  ;

                $discount_price = $data['itemMarket']->discount_price  ;


                $ItemsPrice = ItemsPrice::where('item_id', $data['itemMarket']->id)->where('location_id', $location_id)->first();

                if ($ItemsPrice) {
                    $price = $ItemsPrice['price'];
                    $discount_price = $ItemsPrice['discount_price'];
                }
                $remind = 100;

                if($customerAddresses){
                    if (isset( $customerAddresses->location ) && $customerAddresses->location->store_status){
                        $imports = StoreItemTransactions::where('item_id',$data['itemMarket']->id)->whereHas('transactions', function ($query) use ($location_id) {
                            $query->where('type', 2);
                        })->where('location_id', $location_id)->sum('amount');
                        $exports = StoreItemTransactions::where('item_id', $data['itemMarket']->id)->whereHas('transactions', function ($query) use ($location_id) {
                            $query->where('type', 1);
                        })->where('location_id', $location_id)->sum('amount');
                        $remind = $imports - $exports;
                    }

                }

                return [
                    'id' => $data['itemMarket']->id,
                    'name' => $data['itemMarket']->$name,
                    'image' => $data['itemMarket']->image,
                    'details' => $data['itemMarket']->$details,
                    'price' => (string)$price,
                    'discount_price' => (string)$discount_price,
                    'highest_quantity' => (string)$data['itemMarket']->highest_quantity,
                    'category_name' =>$data['itemMarket']->category->$name,
                    'units_name' => $data['itemMarket']->$unit_name ,
                    'amount_increase' => "1",
                    'features_image' => $data['itemMarket']->features_data->$image_name ,
                    'fav_status' => $data['itemMarket']->fav_status ,
                    'quantity' => (string)$remind,
                    'location_id' => $location_id ,



//                    'order_sub' => $location_id ,

//                    'category' => $this['category'] ?? '',



                ];
                  }
            })
        ];




    }
}
