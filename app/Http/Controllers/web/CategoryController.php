<?php

namespace App\Http\Controllers\web;

use App\Repositories\Category\ICategoryRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Category;
use App\CategoryOrdered;
use App\Locations;
use App\Market;


class CategoryController extends Controller
{
    //
    public $obj;

    public function __construct(ICategoryRepository $category)
    {
        $this->obj = $category;
    }

    public function index(){
        $data = $this->obj->index();
        return view('Admin.Category.view',['data'=>$data]);
    }



    public function show($id){
        $data = $this->obj->show($id);
        return view('Admin.Category.edit',['data'=>$data[0]]);
    }

    public function insert(Request $request){

        $this->validate($request,[
//            'name_ar' => 'required',
//            'name_tr' => 'required',
            'lang' => 'required',
            'p_image' => 'required|mimes:jpeg,png,jpg',
            's_image' => 'mimes:jpeg,png,jpg',
            'p_image_sm' => 'required|mimes:jpeg,png,jpg',
            's_image_sm' => 'mimes:jpeg,png,jpg',
        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',

            'lang.required' => 'يرجى اختيار اللغة',

            'p_image.required' => 'يرجى رفع الصورة الكبيرة بالعربية',
            's_image.required' => 'يرجى رفع الصورة الكبيرة بالتركية',
            'p_image_sm.required' => 'يرجى رفع الصورة الصغيرة بالعربية',
            's_image_sm.required' => 'يرجى رفع الصورة الصغيرة بالتركية',

            'p_image.mimes' => 'يرجى رفع الصورة الكبيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            's_image.mimes' => 'يرجى رفع الصورة الكبيرة بالتركية بالامتدادات (png,jpeg,jpg)',
            'p_image_sm.mimes' => 'يرجى رفع الصورة الصغيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            's_image_sm.mimes' => 'يرجى رفع الصورة الصغيرة بالتركية بالامتدادات (png,jpeg,jpg)',
        ]);

        $obj = $this->obj->store($request);

        $category_id = $obj->id;

        $locations = Locations::where('country_id',$obj->country_id)->get();

        foreach ($locations as $row){
            $max = CategoryOrdered::where('location_id',$row->id)->max('ordered');

            $insert[] = [
                'category_id' => $category_id,
                'location_id' => $row->id,
                'ordered' => $max+1
            ];
            CategoryOrdered::insert($insert);

            $insert= null;
        }



//        $data = Locations::all();
//
//        foreach ($data as $row){
//
//        }



        return redirect()->route('category.view')->with('success','تمت عملية الاضافة بنجاح');

    }


    public function update(Request $request,$id){

        $this->validate($request,[
//            'name_ar' => 'required',
//            'name_tr' => 'required',
            'p_image' => 'mimes:jpeg,png,jpg',
            's_image' => 'mimes:jpeg,png,jpg',
            'p_image_sm' => 'mimes:jpeg,png,jpg',
            's_image_sm' => 'mimes:jpeg,png,jpg',

            'lang' => 'required',
        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'lang.required' => 'يرجى اختيار اللغة',
            'p_image.mimes' => 'يرجى رفع الصورة الكبيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            's_image.mimes' => 'يرجى رفع الصورة الكبيرة بالتركية بالامتدادات (png,jpeg,jpg)',
            'p_image_sm.mimes' => 'يرجى رفع الصورة الصغيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            's_image_sm.mimes' => 'يرجى رفع الصورة الصغيرة بالتركية بالامتدادات (png,jpeg,jpg)',
        ]);

        $this->obj->update($request,$id);

        return redirect()->route('category.view')->with('success','تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:category,id',
        ]);
        $this->obj->delete($request->id);

        CategoryOrdered::where('category_id',$request->id)->delete();

    }

    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:category,id',
            'active' => 'required',
        ]);

        if($request->active == 1){
            return $this->obj->activation($request->id,0);
        }else{
            return $this->obj->activation($request->id,1);
        }

    }

    public function Sorted(Request $request){
        $arr = array();
        for($i=0; $i < count($request->page_id_array); $i++) {
            $res = DB::table('category')->where('id', $request->page_id_array[$i])->update([
                'ordered' => $i
            ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $i
            ];
        }

        return response()->json($arr,200);
    }


    public function ViewSortedDelivery($location_id){



        $data = CategoryOrdered::with(['category_data' => function($q){
            return $q->where('type',1)
                ->where('country_id',auth()->user()->current_country)->get();
        }])->where('location_id',$location_id)
            ->OrderBy('ordered','asc')
            ->get();


//        $data = Category::where('type',1)
//            ->where('country_id',auth()->user()->current_country)->get();
        //dd($data);
        return view('Admin.Category.ordered',[
            'data'=>$data,
            'location_id' => $location_id
            ]);
    }

    public function SortedDelivery(Request $request){
        $arr = array();
        $location_id = $request->location_id;

        CategoryOrdered::where('location_id',$location_id)->delete();

        for($i=0; $i < count($request->page_id_array); $i++) {

            $insert[] = [
                'category_id' => $request->page_id_array[$i],
                'location_id' => $location_id,
                'ordered' => $i
            ];

            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered_delivery' => $i
            ];
        }

        CategoryOrdered::insert($insert);

//        $data = Locations::all();
//
//        foreach ($data as $row){
//
//        }



        return response()->json($arr,200);
    }

    public function items(Request $request, $id)
    {

        $data = Category::find($id);

        $market = Market::with('itemMarket')->whereHas('itemMarket', function ($query)   {
            $query->where('active', 1)->where('country_id',auth()->user()->current_country);
        })->where('category_id', $id)
            ->OrderBy('ordered', 'asc')->get();

        return view('Admin.Category.items', [
            'category' => $data,
            'items' => $market,

        ]);

    }
    public function sortedMarket(Request $request)
    {
 
        $arr = array();
        for ($i = 0; $i < count($request->page_id_array); $i++) {
            $res = DB::table('market')
                ->where('item_id', $request->page_id_array[$i])
                ->where('category_id', $request->category_id)
                ->update([
                    'ordered' => $i
                ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $i
            ];
        }

        return response()->json($arr, 200);
    }

}
