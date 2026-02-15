<?php

namespace App\Http\Controllers\API;

use App\Category;
use App\Country;
use App\SubCategory;
use App\AppsModel;

use App\Customer;
use App\Items;
use App\SlidersOffer;
use App\CustomerAddresses;
use App\Repositories\Category\ICategoryRepository;
use Illuminate\Http\Request;
use App\Http\Resources\ItemResource;

class CategoryController extends APIController
{


    public function __construct(ICategoryRepository $category)
    {

    }

    public function index(Request $request){
        $language = $request->header('Accept-Language');

        $country = Country::where('id', $request->country_id)->first();
        if ($country['p_lang'] == $language) {
            $name = 'name_ar';
            $image = 'p_image';
            $image_sm = 'p_image_sm';
            $image_slider = 'image_ar';
            $id = 1;
        } else {
            $name = 'name_tr';
            $image = 's_image';
            $image_sm = 's_image_sm';
            $id= 2;
            $image_slider = 'image_tr';
        }
        $array = [];
        try {
            $categories= Category::where('type',1)
                ->where('active',1)->where('country_id',$request->country_id)
                ->select(['id', $name.' as name',$image. ' as image',$image_sm. ' as image_sm'])
                ->OrderBy('ordered','asc')->whereNotIn('id',[1,2])->get();

            $sliders = SlidersOffer::where('is_active', 1)
                ->where('country_id',$request->country_id)->OrderBy('id', 'desc')->whereIn('customer_type',[0,$id])->get();

            foreach ($sliders as $item) {
                $dataItem = null;
                if ($item->type == 3) {
                    $dataItem = Items::where('id',$item->item_ids)->first();
                    $dataItem = new ItemResource($dataItem);
                }
                $dataArr['image'] = $item->$image_slider;
                $dataArr['type'] = $item->type;
                $dataArr['url'] = $item->url;
                $dataArr['section_id'] = $item->section_id;
                $dataArr['item_ids'] = $dataItem;
                $dataArr['position'] = 0;
                if ($item->type == 2) {
                    foreach ($categories as $key=>$category){
                        if($category->id ==$item->section_id ){
                            $dataArr['position'] = $key;
                        }
                    }
                }
                 if ($item->to_all || !isset($request->location_id)){
                     array_push($array, $dataArr);
                 }
                 else{
                     if ($request->location_id ){
                         $customerAddresses = CustomerAddresses::find($request->location_id);
                     
                         if (  in_array($customerAddresses->location_id  , json_decode($item->locations ??'[]'))){
                             array_push($array, $dataArr);
                         }
                     }


                 }

                unset($dataArr);
            }


        } catch (\Exception $exception) {

            return $this->internalErrorResponse($exception);

        }
        return $this->successResponse('Fetched Successfully', ['category_data' =>$categories , 'sliders' =>$array]);

    }

    public function getSubCategory(Request $request,$id){

        $language = $request->header('Accept-Language');

        $country = Country::where('id', $request->country_id)->first();
        if ($country['p_lang'] == $language) {
            $name = 'name_ar';
            $image = 'image_ar';
            $image_sm = 'image_sm_ar';
        } else {
            $name = 'name_tr';
            $image = 'image_tr';
            $image_sm = 'image_sm_tr';
        }


        try {
            $data = SubCategory::where('category_id',$id)->select('id',$name.' as name',$image.' as image','category_id',$image_sm.' as image_sm')->orderBy('ordered')->get();

        } catch (\Exception $exception) {

            return $this->internalErrorResponse($exception);

        }


        return $this->successResponse('Fetched Successfully', ['items'=>$data ]);

    }

}
