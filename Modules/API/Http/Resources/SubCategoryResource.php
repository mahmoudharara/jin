<?php


namespace Modules\API\Http\Resources;

use App\SulalaItem;
use Modules\Core\Http\Resources\BaseResource;

class SubCategoryResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {


        $items =  $this->items;

        if ($request->branch_id_arp)
            $items =  $items->whereIn('barcode' ,$request->erp_barcodes);


//        $sulalaItems= SulalaItem::whereIn('barcode',$items->pluck('barcode'))->get();
//
//         $request->request->add(['sulala_items'=>$sulalaItems]);


        return [
            'id' => $this->id,
            'locale_name' => $this->locale_name,
            'active' => 1,
            'products' =>  collect((ItemResource::collection($items))->toArray($request))->filter(function ($item){
                return $item['amount']  > 0 && $item['price'] > 0 ;
            })->values(),

        ];
    }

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


}
