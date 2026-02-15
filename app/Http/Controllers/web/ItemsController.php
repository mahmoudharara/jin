<?php

namespace App\Http\Controllers\web;

use App\Category;
use App\Features;
use App\Items;
use App\Repositories\Items\IItemsRepository;
use Illuminate\Support\Facades\Input;
use App\Units;
use App\Orders;
use App\OrderItems;
use App\Locations;
use App\ItemsPrice;
use App\SubCategory;
use App\Brands;
use App\StoreItemTransactions;
use App\CustomerAddresses;
use App\Http\Resources\StoreItemCollection;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use function foo\func;
use function GuzzleHttp\Promise\all;


class ItemsController extends Controller
{
    //
    public $obj;

    public function __construct(IItemsRepository $items)
    {
        $this->obj = $items;
    }


    public function Live(Request $request){
        //return 1;

        $filed = $request->field;
        if($filed == 'barcode'){

            $count = DB::table('items')->where('barcode', $request->value)->where('id','!=', $request->item_id)->where('country_id',auth()->user()->current_country)->count();
            //return $request->field.' | '.$request->item_id;
            if($count == 0){
                try{
                    $obj = Items::find($request->item_id);
                    $obj->$filed = $request->value;
                    $obj->save();
                    if($filed == 'barcode'){
                        return $obj->$filed;
                    }else{
                        return number_format(floatval($obj->$filed), 2);
                    }

                }catch (\Exception $e){
                    return -1;
                }
            }


        }else{
            try{
                $obj = Items::find($request->item_id);
                $obj->$filed = $request->value;
                $obj->save();
                if($filed == 'barcode'){
                    return $obj->$filed;
                }else{
                    return number_format(floatval($obj->$filed), 2);
                }

            }catch (\Exception $e){
                return -1;
            }
        }


    }




    public function index(Request $request){

        $data = $this->obj->index();
        $category = Category::where('type',1)
            ->where('country_id',0)
            ->orWhere('country_id',auth()->user()->current_country)
            ->OrderBy('ordered','asc')->get();
        $category1 = $category2 = $category3=$offers = $activeData = [];
//        foreach ($data as $row){
//            if($row->active == 1){
//                $activeData[] = $row;
//                if($row->category_id == 1)
//                    $category1[] = $row;
//                elseif($row->category_id == 2)
//                    $category2[] = $row;
//                /*elseif ($row->category_id == 3)
//                    $category3[] = $row;*/
//                if($row->offer == 1){
//                    $offers[] =$row;
//                }
//            }
//        }
//        $sorted = array_values(Arr::sort($offers, function ($value) {
//            return $value['ordered_offer'];
//        }));
        $features = Features::where('id',0)->orWhere('country_id',auth()->user()->current_country)->get();
        return view('Admin.Items.view',[
//            'data'=>$activeData,
//            'category1'=>$category1,
//            'category2'=>$category2,
            /*'category3'=>$category3,*/
            'features'=>$features,
            'category'=> $category,
            //'offers'=> $sorted,

        ]);


    }

    public function getAllDataAjax($category){

        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');

        $s_type = $request->get('s_type');

        if($s_type == 2){
            $data = Items::with('category')->where('active', 1)
                ->where('country_id', auth()->user()->current_country)
                ->where('category_id',$category)
                ->orderBy('id', 'desc');
            $count = Items::where('active', 1)
                ->where('country_id', auth()->user()->current_country)
                ->where('category_id',$category)
                ->get()->count();
        }elseif($s_type == 3){
            $data = Items::with('category')->where('active', 0)
                ->where('country_id', auth()->user()->current_country)
                ->where('category_id',$category)
                ->orderBy('id', 'desc');
            $count = Items::where('country_id', auth()->user()->current_country)
                ->where('category_id',$category)
                ->get()->count();
        }else{
            $data = Items::with('category')
                ->where('country_id', auth()->user()->current_country)
                ->where('category_id',$category)
                ->orderBy('id', 'desc');
            $count = Items::where('active', 1)
                ->where('country_id', auth()->user()->current_country)
                ->where('category_id',$category)
                ->get()->count();
        }

        if ($length != -1) {
            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data->where(function ($query) use ($searchKey) {
                $query->where('name_ar', 'like', '%' . $searchKey . '%')
                    ->orWhere('name_tr', 'like', '%' . $searchKey . '%')
                    ->orWhere('barcode', 'like', '%' . $searchKey . '%');
            });


        }

        $data2['iTotalRecords'] = $count;
        $data2['iTotalDisplayRecords'] = $count;
        $data2['data'] = $data->get();
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
//        $data =$data->get();

        return $data2;
    }

    public function NotActive(){
        $data = $this->obj->indexNotActive();
        $category = Category::where('type',1)
            ->where('country_id',auth()->user()->current_country)
            ->OrderBy('ordered','asc')->get();
        $category1 = $category2 = $category3=$offers = $NotactiveData = [];
        foreach ($data as $row){

//            if($row->active == 0){
                $NotactiveData[] = $row;
                if($row->category_id == 1)
                    $category1[] = $row;
                elseif($row->category_id == 2)
                    $category2[] = $row;
                /*elseif ($row->category_id == 3)
                    $category3[] = $row;*/
                if($row->offer == 1){
                    $offers[] =$row;
                }
//            }

        }
        $sorted = array_values(Arr::sort($offers, function ($value) {
            return $value['ordered_offer'];
        }));
        $features = Features::where('id',0)->orWhere('country_id',auth()->user()->current_country)->get();
        return view('Admin.Items.view_deactive',[
            'data'=>$NotactiveData,
            'category1'=>$category1,
            'category2'=>$category2,
            /*'category3'=>$category3,*/
            'features'=>$features,
            'category'=> $category,
            'offers'=> $sorted
        ]);


    }



    public function market($id){
        $s_type = $request->get('s_type');

        $data = $this->obj->market3($id,$s_type);
        //$data = $this->obj->market2($id);
        $category = Category::where('id',$id)
            ->where('country_id',auth()->user()->current_country)
            ->first();

        $features = Features::where('id',0)->orWhere('country_id',auth()->user()->current_country)->get();
        $subCategory = SubCategory::where('category_id',$id)->get();
        return view('Admin.Items.market',[
            'data'=> $data,
            'features'=>$features,
            'category'=>$category,
            'subCategories'=>$subCategory,
            'id' => $id
        ]);


    }

    public function show_add_page(){
        $categories = Category::with('Sub_category_data')->whereIn('id',[1,2])->orWhere('country_id',auth()->user()->current_country)->get();
        //dd($categories);
        $units = Units::where('active',1)->get();
        $features = Features::
        where('id',0)->orWhere('country_id',auth()->user()->current_country)
        ->where('active',1)
            ->get();
        $locations = Locations::where('active',1)
            ->where('country_id',auth()->user()->current_country)
            ->get();
        $array = [];
        if(is_array(json_decode(auth()->user()->locations))  && auth()->user()->role_id != 4 &&   auth()->user()->role_id != 5){
            foreach ($locations as $location){
                if (in_array($location->id,json_decode(auth()->user()->locations))) {
                    array_push($array,$location);
                }
            }
            ;
        } else{
            $array = $locations;
        }
        $brands = Brands::where('active',1)->get();
        return view('Admin.Items.add',[
            'categories'=>$categories,
            'units'=>$units ,
            'features'=>$features ,
            'locations'=>$array,
            'brands'=>$brands,

        ]);
    }

    public function GetSubCategory(Request $request){
        $data = SubCategory::where('active',1)->where('category_id',$request->category_id)->get();
        $select="<option value='0'>".trans('panel.SubCategory')."</option>";
        foreach ($data as $row){
            $select.="<option value='".$row->id."'>".$row->name_ar."</option>";
        }

        return $select;
    }

    public function show($id){
        $data = $this->obj->show($id);

        $categories = Category::with('Sub_category_data')->whereIn('country_id',[auth()->user()->current_country,0])->get();
        $units = Units::where('active',1)->get();
        $features = Features::where('active',1)
            ->where('id',0)->orWhere('country_id',auth()->user()->current_country)
            ->get();
//        $ItemView = ItemView::where('item_id',$id)->pluck('category_id')->toArray();
        $locations = Locations::where('active',1)
            ->where('country_id',auth()->user()->current_country)
            ->get();
        $ItemsPrice = ItemsPrice::where('item_id',$id)->get();
        $viewer = DB::table('market')->where('item_id',$id)->pluck('category_id')->toArray();
        $viewerSub = DB::table('market')->where('item_id',$id)->pluck('sub_category_id')->toArray();
        $sub_category = SubCategory::where('active',1)->where('category_id',$data[0]->category_id)->get();
        $brands = Brands::where('active',1)->get();
        $array = [];
        if(is_array(json_decode(auth()->user()->locations))  && auth()->user()->role_id != 4 &&   auth()->user()->role_id != 5){
            foreach ($locations as $location){
                if (in_array($location->id,json_decode(auth()->user()->locations))) {
                    array_push($array,$location);
                }
            }
            ;
        } else{
            $array = $locations;
        }
        return view('Admin.Items.edit',[
            'categories'=>$categories,'units'=>$units ,
            'features'=>$features,
            'data'=>$data[0],
            'viewer'=>$viewer,
            'viewerSub'=>$viewerSub,
            'locations'=>$array,
            'ItemsPrice'=>$ItemsPrice,
            'sub_category'=>$sub_category,
            'brands'=>$brands
        ]);
    }




    public function validateRequest(Request $request){
        Validator::extend('unique_custom', function ($attribute, $value, $parameters)
        {
            // Get the parameters passed to the rule
            list($table, $field) = $parameters;

            // Check the table and return true only if there are no entries matching
            // both the first field name and the user input value as well as
            // the second field name and the second field value
            /*
             * ,Rule::unique(function () use ($request){
                $count = 0;
                if($request->barcode){
                    $count = Items::where('barcode',$request->barcode)->where('country_id',auth()->user()->current_country)->count();
                }
                return $count == 0;
            }),
             *
             */
            return DB::table($table)->where($field, $value)->where('country_id',auth()->user()->current_country)->count() == 0;
        });
        $this->validate($request,[
            'name_ar' => 'required',
//            'name_tr' => 'required',
            'unit_name_ar' => 'required',
//            'unit_name_tr' => 'required',
            'category_id' => 'required',
            //'brands_id' => 'required',
            'lang' => 'required',
//            'unit_id' => 'required',
            'feature_id' => 'required',
//            'details_ar' => 'required',
//            'details_tr' => 'required',
//            'details_ar' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id < 0;
//            }),
//            'details_tr' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id < 0;
//            }),
//            'details_ar1' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id > 3;
//            }),
//            'details_tr1' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id > 3;
//            }),
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'quantity' => 'nullable|numeric',
            'image' => 'required|mimes:jpeg,png,jpg',
            //'barcode' => 'nullable|unique:items',
            'barcode' => 'nullable|unique_custom:items,barcode,'.$request->barcode
        ],[
            'barcode.unique' => 'هذا الباركود مستخدم مسبقا',
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',


            'unit_name_ar.required' => 'يرجى ادخال الوحدة بالعربي',
            'unit_name_tr.required' => 'يرجى ادخال الوحدة بالتركية',

            'category_id.required' => 'يرجى اختيار التصنيف',
            'brands_id.required' => 'يرجى اختيار الماركة',
            'lang.required' => 'يرجى اختيار اللغة',
            'unit_id.required' => 'يرجى اختيار الوحدة',
            'feature_id.required' => 'يرجى اختيار الميزة',

            'details_ar.required' => 'يرجى ادخال التفاصيل بالعربية',
            'details_tr.required' => 'يرجى ادخال التفاصيل بالتركية',
            'details_ar1.required' => 'يرجى ادخال التفاصيل بالعربية',
            'details_tr1.required' => 'يرجى ادخال التفاصيل بالتركية',

            'price.required' => 'يرجى ادخال السعر',
            'price.numeric' => 'السعر يجب ان يكون رقم',
            'discount_price.numeric' => 'السعر بعد الخصم يجب ان يكون رقم',

            'image.required' => 'يرجى رفع صورة',
            'image.image' => 'يرجى رفع صورة',
            'image.mimes' => 'يرجى رفع صورة بالامتدادات (png,jpeg,jpg)',
            'barcode.unique_custom' => 'الباركود موجود مسبقا',
            /*'quantity.numeric' => 'الكمية يجب ان يكون رقم',*/
        ]);
    }


    public function insert(Request $request){
    //dd($request->sub_viewer[2]);


//        if(isset($request->viewer)){
//            $arr = [];
//            foreach ($request->viewer as $key => $v){
//                $arr[] = [
//                    'item_id'=> 1,
//                    'category_id'=> $v,
//                    'sub_category_id' => $request->sub_viewer[$key]
//                ];
//            }
//            //DB::table('market')->insert($arr);
//        }
//
//        dd($arr);

        $this->validateRequest($request);



//        $viewer = $request->viewer ;
        $data = $this->obj->store($request);
//        for ($x = 0; $x < count($viewer); $x++) {
//            ItemView::create([
//                "item_id" =>$data['id'],
//                "category_id" =>$viewer[$x],
//            ]);
//        }

        if(isset($request->location)){
            $locations = $request->location;
            $location_price = $request->location_price;
            $location_discount_price= $request->location_discount_price;
        for ($x = 0; $x < count($locations); $x++) {
            if($location_price[$x] != null){
                if($location_discount_price[$x] == null){
                    $location_discount_price[$x] = 0;
                }
                $itemPrice = new ItemsPrice;
                $itemPrice->item_id =$data['id'];
                $itemPrice->location_id =$locations[$x];
                $itemPrice->price =$location_price[$x];
                $itemPrice->discount_price =$location_discount_price[$x];
                $itemPrice->save();
            }

        }
        }

        return redirect()->back()->with('success','تمت عملية الاضافة بنجاح');
        if($data->category_id >= 3){
            //return redirect()->route('items.market',$data->category_id)->with('success','تمت عملية التعديل بنجاح');
            return redirect()->route('items.market',$data->category_id)->with('success','تمت عملية الاضافة بنجاح');

        }else{
            return redirect()->route('items.view')->with('success','تمت عملية الاضافة بنجاح');

        }

    }

    public function update(Request $request,$id){

//        dd($request->all());
        Validator::extend('unique_custom', function ($attribute, $value, $parameters)
        {
            // Get the parameters passed to the rule
            list($table, $field,$field2,$value2) = $parameters;

            return DB::table($table)->where($field, $value)->where($field2,'!=', $value2)->where('country_id',auth()->user()->current_country)->count() == 0;
        });
        $this->validate($request,[
            'name_ar' => 'required',
//            'name_tr' => 'required',
            'category_id' => 'required',
//            'unit_id' => 'required',
            'unit_name_ar' => 'required',
//            'unit_name_tr' => 'required',
            'feature_id' => 'required',
//            'details_ar' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id < 0;
//            }),
//            'details_tr' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id < 0;
//            }),
//            'details_ar1' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id > 3;
//            }),
//            'details_tr1' => Rule::requiredIf(function () use ($request) {
//                return $request->category_id > 3;
//            }),
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'quantity' => 'nullable|numeric',
            'image' => 'nullable|mimes:jpeg,png,jpg',
            'lang' => 'required',
            'barcode' => 'nullable|unique_custom:items,barcode,id,'.$id,

        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'barcode.unique' => 'هذا الباركود مستخدم مسبقا',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'lang.required' => 'يرجى اختيار اللغة',
            'category_id.required' => 'يرجى اختيار التصنيف',
            'unit_id.required' => 'يرجى اختيار الوحدة',
            'feature_id.required' => 'يرجى اختيار الميزة',

            'unit_name_ar.required' => 'يرجى ادخال الوحدة بالعربي',
            'unit_name_tr.required' => 'يرجى ادخال الوحدة بالتركية',

            'details_ar.required' => 'يرجى ادخال التفاصيل بالعربية',
            'details_tr.required' => 'يرجى ادخال التفاصيل بالتركية',
            'details_ar1.required' => 'يرجى ادخال التفاصيل بالعربية',
            'details_tr1.required' => 'يرجى ادخال التفاصيل بالتركية',

            'price.required' => 'يرجى ادخال السعر',
            'price.numeric' => 'السعر يجب ان يكون رقم',
            'discount_price.numeric' => 'السعر بعد الخصم يجب ان يكون رقم',

            /*'quantity.numeric' => 'الكمية يجب ان يكون رقم',*/


            'image.image' => 'يرجى رفع صورة',
            'image.mimes' => 'يرجى رفع صورة بالامتدادات (png,jpeg,jpg)',
            'barcode.unique_custom' => 'الباركود موجود مسبقا',
        ]);


//        $viewer = $request->viewer ;
//        ItemView::where('item_id',$id)->delete();
//        for ($x = 0; $x < count($viewer); $x++) {
//            ItemView::create([
//                "item_id" =>$id,
//                "category_id" =>$viewer[$x],
//            ]);
//        }

        $data = $this->obj->update($request,$id);
//        dd($request-all());
        ItemsPrice::where('item_id',$id)->delete();
        if(isset($request->location)){

            $locations = $request->location;
            $location_price = $request->location_price;
            $location_discount_price= $request->location_discount_price;
            for ($x = 0; $x < count($locations); $x++) {
                if($location_price[$x] != null){
                    if($location_discount_price[$x] == null){
                        $location_discount_price[$x] = 0;
                    }
                    $itemPrice = new ItemsPrice;
                    $itemPrice->item_id =$data['id'];
                    $itemPrice->location_id =$locations[$x];
                    $itemPrice->price =$location_price[$x];
                    $itemPrice->discount_price =$location_discount_price[$x];
                    $itemPrice->save();
                }

            }
        }
        return redirect()->back()->with('success','تمت عملية التعديل بنجاح');
        if($data->category_id >= 3){
            return redirect()->route('items.market',$data->category_id)->with('success','تمت عملية التعديل بنجاح');

        }else{
            return redirect()->route('items.view')->with('success','تمت عملية التعديل بنجاح');

        }

    }






    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:items,id',
            'active' => 'required',
        ]);

        if($request->active == 1){
            return $this->obj->activation($request->id,0);
        }else{
            return $this->obj->activation($request->id,1);
        }

    }

    public function deleteFromOffer(Request $request){
//        return $request->id;
        $this->validate($request,[
            'id' => 'required|exists:items,id',

        ]);

        $obj = Items::find($request->id);
        $obj->offer= 0;
        $obj->save();
        return 1;

    }

    public function activation_all(Request $request){
        $ids = $request->input('ids');
        foreach ($ids as $id){
            $this->obj->activation($id,$request->type);
        }
        return 1;
    }

    public function delete(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:items,id',
        ]);
        $this->obj->delete($request->id);
    }


    public function delete_all(Request $request){
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

    public function Sorted(Request $request){
        $arr = array();
        dd($request->all());
        for($i=0; $i < count($request->page_id_array); $i++) {
            $res = DB::table('items')->where('category_id',$request->category_id)->where('id', $request->page_id_array[$i])->update([
                'ordered' => $i
            ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $i
            ];
        }

        return response()->json($arr,200);
    }
    public function sortedOffer(Request $request){
        $arr = array();
        for($i=0; $i < count($request->page_id_array); $i++) {
            $res = DB::table('items')->where('offer',1)->where('id', $request->page_id_array[$i])->update([
                'ordered_offer' => $i
            ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered_offer' => $i
            ];
        }

        return response()->json($arr,200);
    }


    public function SortedMarket(Request $request){
        $arr = array();
        for($i=0; $i < count($request->page_id_array); $i++) {
            $res = DB::table('items')->where('id', $request->page_id_array[$i])->update([
                'ordered' => $i
            ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $i
            ];
        }

        return response()->json($arr,200);
    }
  public function getToSelect (Request $request){
        $key = $request->key;

      $data = Items::search($key)->Items(1)
          ->where('items.country_id', auth()->user()->current_country)
          ->where('items.active', 1)->get();



      return $data;
  }

  ////////////////////////////////////////////////////////
    public function TransactionStore($location_id,$order_id,$item_id,$quantity,$type){

        $locationsDatas = Locations::where('id', $location_id)->first();
        $location = $locationsDatas->id;
        if($locationsDatas->parent_id != 0){
            $location = $locationsDatas->parent_id;
        }
        if ($locationsDatas->store_status) {
            $objStoreItemTransactions = new StoreItemTransactions;
            $objStoreItemTransactions->item_id = $item_id;
            $objStoreItemTransactions->transaction_type_id = $type;
            $objStoreItemTransactions->amount = $quantity;
            $objStoreItemTransactions->location_id = $location;
            $objStoreItemTransactions->order_id = $order_id;
            $objStoreItemTransactions->save();

        }
    }


    public function addItem(Request $request){

        $validator = $this->validate($request,[
            'id' => 'required|exists:items,id',
            'orderId' => 'required|exists:orders,id',
            'quantityNewItem' => 'required|numeric|min:1',

        ]
        , [
                'id.required' => 'الرجاء اختيار صنف لاضافته',
                'orderId.required' => 'الرجاء تحديد رقم الطلب',
                'quantityNewItem.required' => 'الرجاء تحديد الكمية ',
                'quantityNewItem.min' => 'الرجاء ادخال كمية صحيحة '
            ]
        );
        $items_data = Items::find($request->id);
        $dataOrder =  Orders::find($request->orderId);
        $orderItem = OrderItems::where('order_id',$request->orderId)->where('item_id',$request->id)->first();

        $location_data = CustomerAddresses::where('id', $request->location_id)->first();
        $locationsDatas = Locations::where('id', $location_data->location_id)->first();

        $delivery_price = $locationsDatas->delivery_price;
        if ($locationsDatas->delivery_price_after != null) {
            $delivery_price = $locationsDatas->delivery_price_after;
        }

        $dataOrder->delivery_price = $delivery_price;


        if($orderItem){






            $newQuantity = $orderItem['quantity'] + $request->quantityNewItem;
            if($items_data->discount_price != 0 ){
                $newtotalPrice = $newQuantity *$items_data->discount_price;
            }else{
                $newtotalPrice = $newQuantity *$items_data->price;
            }

            $orderItem->quantity = $newQuantity;
            $orderItem->total_price = $newtotalPrice;
            $orderItem->save();
            $newTotalBefore = $dataOrder['total_before'] - $orderItem['total_price'] +  $newtotalPrice;
            $newTotal =   $dataOrder['total_before'] - $orderItem['total_price'] +  $newtotalPrice - $dataOrder['discount'];

            $dataOrder->total_before =$newTotalBefore;
            $dataOrder->total =$newTotal;
            $dataOrder->save();

        }else{


            $wared = StoreItemTransactions::where('item_id', $request->id)->whereHas('transactions', function ($query) use ($request) {
                $query->where('type', 2);
            })->where('location_id', $request->location_id)->sum('amount');

            $sader = StoreItemTransactions::where('item_id', $request->id)->whereHas('transactions', function ($query) use ($request) {
                $query->where('type', 1);
            })->where('location_id', $request->location_id)->sum('amount');

            $remind = $wared - $sader;

            //return $wared;
            if($remind < $request->quantityNewItem){
                //$validator->errors()->add('password', 'Password wrong');
                return response()->json([
                    'message' => "The given data was invalid.",
                    'errors' => [
                        'quantityNewItem' => ["لا يوجد كمية كافية للاضافة"]
                    ]
                ],422);
            }

//            $location_data = CustomerAddresses::where('id', $dataOrder->location_id)->first();
//            $locationsData = Locations::where('id', $location_data->location_id)->first();


            if($items_data->discount_price != 0 ){
                $price =  $request->quantityNewItem *$items_data->discount_price;
            }else{
                $price =  $request->quantityNewItem *$items_data->price;
            }

            $obj2 = new OrderItems();
            $obj2->order_id = $request->orderId;
            $obj2->item_id = $request->id;
            $obj2->quantity = $request->quantityNewItem;
            $obj2->order_date = $items_data->order_date;
            if($request->isGift == 1 ){
                $obj2->total_price = 0;
                $obj2->is_gift = 1;
            }else{
                $obj2->total_price = $price;
                $obj2->is_gift = 0;
            }
            $obj2->data = json_encode($items_data);
            $obj2->save();

            $this->TransactionStore($request->location_id,$obj2->order_id,$obj2->item_id,$obj2->quantity,2);


           /* $objStoreItemTransactions= new StoreItemTransactions;
            $objStoreItemTransactions->item_id = $obj2->item_id;
            $objStoreItemTransactions->transaction_type_id =2;
            $objStoreItemTransactions->amount = $obj2->quantity;
            $objStoreItemTransactions->location_id = $request->location_id;
            $objStoreItemTransactions->order_id = $obj2->order_id;
            $objStoreItemTransactions->save();*/


            $newTotalBefore = $dataOrder['total_before'] +  $obj2->total_price;
            $newTotal =  $dataOrder['total_before'] +  $obj2->total_price - $dataOrder['discount'];

            $dataOrder->total_before =$newTotalBefore;
            $dataOrder->total =$newTotal;
            $dataOrder->save();



            return 1;
        }


    }

}
