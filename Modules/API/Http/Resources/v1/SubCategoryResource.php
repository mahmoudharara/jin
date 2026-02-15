<?php


namespace Modules\API\Http\Resources\v1;

use App\ItemView;
use Illuminate\Support\Facades\DB;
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

      $getItems =  ItemView::where(['country_id'=>$request->header('country_id'),'sub_category_id'=>$this->id])->get();
//        $getItems = DB::select(
//            'CALL get_sulala_items('.$this->id.','.request().')'
//        );

        $items= collect($getItems)->filter(function ($item) {
                return $item->quantity - request()->error_coefficient > 0 && $item->price > 0 ;
            })->values();



        return [
            'id' => $this->id,
            'locale_name' => $this->locale_name,
            'active' => 1,
            'products' =>  (ItemResource::collection($items)->toArray($request))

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
