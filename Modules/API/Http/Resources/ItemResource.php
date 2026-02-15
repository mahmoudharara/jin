<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use App\CustomerFavorite;
use App\ItemsPrice;

use App\StoreItem;
use App\SulalaItem;
use Modules\Core\Http\Resources\BaseResource;

class ItemResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */



    public function toArray($request)
    {


//        $price = $this['price'];
//        $discount_price = $this['discount_price'];
//        $ItemsPrice = ItemsPrice::where('item_id', $this['id'])->where('location_id', $request->location_id)->first();
//        if ($ItemsPrice) {
//            $price = $ItemsPrice['price'];
//            $discount_price = $ItemsPrice['discount_price'];
//        }
//        $storeItem = StoreItem::where('item_id', $this['id'])->where('location_id', $request->location_id)->first();
//        $amount = $storeItem ? $storeItem->amount : 0;
//
//        if ($request->branch_id_arp && $request->erp_items) {
//            $erp_item = collect($request->erp_items)->where('Barcode' , $this->barcode)->first();
//
//          if ($erp_item){
//              $price = $erp_item['CostPrice'];
//              $discount_price = 0;
//              $amount = $erp_item['Qty'];
//          }
//        }

//         $pricing=$this->pricesing_data_item;


//        $this->pricesing_data_item['discount_price']
//        $this->pricesing_data_item['amount']
        $item=$this->pricesing_data_item;
//        dd($item);
//        if (!$request->sulala_items)
//            $item=SulalaItem::where('barcode',$this->barcode)->first();
//        else
//        $item= collect($request->sulala_items)->where('barcode',$this->barcode)->first();
        return [
            'id' => $this->id,
            'locale_name' => $this->getAttributeByLocale($this->name),
            'image' =>  $this->image?image_url_files($this->image):$this->image_link,
            'local_details' => $this->getAttributeByLocale($this->description),
            'price' =>isset($item['price'])?$item['price']:$this->price??0,
            'discount_price' =>$request->connect_with_sulala_moll?0:$this->discount_price??0,
            'country_id' => $this->country_id?? 0,
            'highest_quantity' => $this->highest_quantity ?? 0,
            'local_unit' => $this->getAttributeByLocale($this->unit),
            'is_favorite' =>  auth(CUSTOMER_GUARD)->check() ? CustomerFavorite::where(['customer_id' => auth(CUSTOMER_GUARD)->id(), 'item_id' => $this->id])->count() > 0 : false,
            'amount' => isset($item['amount'])?$item['amount']:$this->amount??0,
            'brand' => optional($this->brand)->locale_name,
            'barcode' => $this->barcode,
            'is_active' => $this->active,
            'feature_image' => image_url_files($this->getAttributeByLocale(optional($this->features_data)->image)),
            'hint_note' => $this->hint_note,
            'has_note' => (bool)$this->has_note,

        ];
    }
//auth(CUSTOMER_GUARD)->check() ? CustomerFavorite::where(['customer_id' => auth(CUSTOMER_GUARD)->id(), 'item_id' => $this->id])->count() > 0 :
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return array_merge($this->toArray($request), [

        ]);
    }

    public function serializeForCloudApi($request, $data)
    {
        return array_merge($this->toArray($request), [

        ]);
    }
}
