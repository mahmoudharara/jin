<?php

namespace App\Http\Controllers\API;

use App\Items;
use App\Category;
use App\Repositories\Category\ICategoryRepository;
use App\Sliders;
use App\SlidersOffer;
use Illuminate\Http\Request;


class SliderOfferController extends APIController
{
    //

    public function __construct()
    {
        //$this->middleware('API');
    }

    public function GetSlider(Request $request)
    {
        $langs = $request->header('Accept-Language');
        $array = [];
        try {



            $data = SlidersOffer::where('is_active', 1)->OrderBy('id', 'desc');
                   if ($langs == "ar") {
                       $data = $data->whereIn('customer_type',[0,1]);
                   } else {
                       $data = $data->whereIn('customer_type',[0,2]);
                   }
            $data = $data->get();
            foreach ($data as $item) {
                $dataItemA = null;
                if ($item->type == 3) {
                    if ($langs == 'ar') {
                        $language = 1;
                    } else {
                        $language = 2;
                    }
                    $dataItem = Items::Items($language)->where('items.id',$item->item_ids)->first();
                    if($dataItem){
                        $dataItemA = $dataItem;
                    }

                }
                if ($langs == "ar") {
                    $dataArr['image']  = $item->image_ar;
                } else {
                    $dataArr['image']  = $item->image_tr;
                }
                $dataArr['type'] = $item->type;
                $dataArr['url'] = $item->url;
                $dataArr['section_id'] = $item->section_id;
                $dataArr['item_ids'] = $dataItemA;
                $dataArr['position'] = 0;
                if ($item->type == 2) {
                    $categories = Category::where('active',1)->whereNotIn('id',[1,2])->orderBy('ordered','asc')->get();
                    foreach ($categories as $key=>$category){
                      if($category->id ==$item->section_id ){
                          $dataArr['position'] = $key;
                      }
                    }
                }
//                if ($item->type == 1) {
//                    $dataArr['url'] = $item->url;
//                } elseif ($item->type == 2) {
//                    $dataArr['section_id'] = $item->section_id;
//                } else {
//                    $dataArr['item_ids'] = $item->item_ids;
//                }
                array_push($array, $dataArr);
                unset($dataArr);


            }

            //$data = $this->UnSetData(['date','active'],$data);


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $array);
    }

}
