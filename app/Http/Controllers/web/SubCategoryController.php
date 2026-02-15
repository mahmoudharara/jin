<?php

namespace App\Http\Controllers\web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

use App\SubCategory;
use App\Category;
use App\Items;
use App\Market;


class SubCategoryController extends Controller
{
    //
    public $obj;


    public function index($id)
    {
        $data = SubCategory::whereHas('category_details', function ($q) {
            return $q->where('country_id', auth()->user()->current_country);
        })->where('category_id', $id)->orderBy('ordered', 'asc')->get();
        $category = Category::find($id);
        return view('Admin.SubCategory.view', [
            'data' => $data,
            'category_id' => $id,
            'category' => $category
        ]);
    }

    public function AddPage($category_id)
    {
        //$category = Category::where('country_id',auth()->user()->current_country)->get();
        return view('Admin.SubCategory.add', ['category_id' => $category_id]);
    }

    public function show($id)
    {
        //$category = Category::where('country_id',auth()->user()->current_country)->get();
        $data = SubCategory::where('id', $id)->first();
        return view('Admin.SubCategory.edit', ['data' => $data]);
    }

    public function insert(Request $request, $category_id)
    {

        $this->validate($request, [
            'name_ar' => 'required',
            'name_tr' => 'nullable',
            //'category_id' => 'required',
            'lang' => 'required',
            'image_ar' => 'mimes:jpeg,png,jpg',
            'image_tr' => 'mimes:jpeg,png,jpg',
            'image_sm_ar' => 'mimes:jpeg,png,jpg',
            'image_sm_tr' => 'mimes:jpeg,png,jpg',
        ], [
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',

            'category_id.required' => 'يرجى اختيار القسم',
            'lang.required' => 'يرجى اختيار اللغة',

            'image_ar.required' => 'يرجى رفع الصورة الكبيرة بالعربية',
            'image_tr.required' => 'يرجى رفع الصورة الكبيرة بالتركية',
            'image_sm_ar.required' => 'يرجى رفع الصورة الصغيرة بالعربية',
            'image_sm_tr.required' => 'يرجى رفع الصورة الصغيرة بالتركية',

            'image_ar.mimes' => 'يرجى رفع الصورة الكبيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_tr.mimes' => 'يرجى رفع الصورة الكبيرة بالتركية بالامتدادات (png,jpeg,jpg)',
            'image_sm_ar.mimes' => 'يرجى رفع الصورة الصغيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_sm_tr.mimes' => 'يرجى رفع الصورة الصغيرة بالتركية بالامتدادات (png,jpeg,jpg)',
        ]);

        $obj = new SubCategory();
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr ?? '';
        $obj->category_id = $category_id;
        $obj->lang = $request->lang;

        if ($request->hasFile('image_ar')) {
            $image = $request->file('image_ar');
            $new_image = time() . "_ar." . $request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }

        if ($request->hasFile('image_tr')) {
            $image = $request->file('image_tr');
            $new_image = time() . "_tr." . $request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }

        if ($request->hasFile('image_sm_ar')) {
            $image = $request->file('image_sm_ar');
            $new_image = time() . "_sm_ar." . $request->file('image_sm_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_sm_ar = $new_image;
        }

        if ($request->hasFile('image_sm_tr')) {
            $image = $request->file('image_sm_tr');
            $new_image = time() . "_sm_tr." . $request->file('image_sm_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_sm_tr = $new_image;
        }

        $obj->save();

        return redirect()->route('sub.category.view', $category_id)->with('success', 'تمت عملية الاضافة بنجاح');

    }


    public function update(Request $request, $id, $category_id)
    {

        $this->validate($request, [
            'name_ar' => 'required',
            'name_tr' => 'nullable',
            'image_ar' => 'mimes:jpeg,png,jpg',
            'image_tr' => 'mimes:jpeg,png,jpg',
            'image_sm_ar' => 'mimes:jpeg,png,jpg',
            'image_sm_tr' => 'mimes:jpeg,png,jpg',

            'lang' => 'required',
            //'category_id' => 'required',
        ], [
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'lang.required' => 'يرجى اختيار اللغة',
            'category_id.required' => 'يرجى اختيار القسم',
            'image_ar.mimes' => 'يرجى رفع الصورة الكبيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_tr.mimes' => 'يرجى رفع الصورة الكبيرة بالتركية بالامتدادات (png,jpeg,jpg)',
            'image_sm_ar.mimes' => 'يرجى رفع الصورة الصغيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_sm_tr.mimes' => 'يرجى رفع الصورة الصغيرة بالتركية بالامتدادات (png,jpeg,jpg)',
        ]);

        $obj = SubCategory::find($id);
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr ?? '';
        $obj->lang = $request->lang;

        if ($request->hasFile('image_ar') and $request->file('image_ar') != $request->old_image_ar) {
            $image = $request->file('image_ar');
            $new_image = time() . "_ar." . $request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }

        if ($request->hasFile('image_tr') and $request->file('image_tr') != $request->old_image_tr) {
            $image = $request->file('image_tr');
            $new_image = time() . "_tr." . $request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }

        if ($request->hasFile('image_sm_ar') and $request->file('image_sm_ar') != $request->old_image_sm_ar) {
            $image = $request->file('image_sm_ar');
            $new_image = time() . "_sm_ar." . $request->file('image_sm_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_sm_ar = $new_image;
        }

        if ($request->hasFile('image_sm_tr') and $request->file('image_sm_tr') != $request->old_image_sm_tr) {
            $image = $request->file('image_sm_tr');
            $new_image = time() . "_sm_tr." . $request->file('image_sm_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_sm_tr = $new_image;
        }
        $obj->save();

        return redirect()->route('sub.category.view', $category_id)->with('success', 'تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:sub_category,id',
        ]);
        SubCategory::where('id', '=', $request->id)->delete();
    }

    public function activation(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:sub_category,id',
            'active' => 'required',
        ]);

        if ($request->active == 1) {
            $obj = SubCategory::find($request->id);
            $obj->active = 0;
            $obj->save();
            return 0;
        } else {
            $obj = SubCategory::find($request->id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }

    }

    public function Sorted(Request $request)
    {
        $arr = array();
        $index =1000;
        for ($i = 0; $i < count($request->page_id_array); $i++) {
            $index = $index +1000;
            $res = DB::table('sub_category')
                ->where('id', $request->page_id_array[$i])
                ->update([
                'ordered' => $i
            ]);
            $items = Market::
                where('sub_category_id', $request->page_id_array[$i])
                ->OrderBy('ordered', 'asc')->get();
            foreach ($items as $key=>$item){
                $indexItem= $index +$key;
                  $item->update([
                    'ordered' => $indexItem + $key
                ]);
//                $arr2[] = [
//                    'item' => $item,
//                    'ordered' => $indexItem+ $key
//                ];

            }


            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $i
            ];

        }

        return response()->json($arr, 200);
    }


    public function SortedMarket(Request $request)
    {
        $subCategory = SubCategory::find($request->sub_category_id);
        $arr = array();
        $index= 1000 *($subCategory->ordered );
        for ($i = 0; $i < count($request->page_id_array); $i++) {

            $res = DB::table('market')
                ->where('item_id', $request->page_id_array[$i])
                ->where('category_id', $request->category_id)
                ->where('sub_category_id', $request->sub_category_id)
                ->update([
                'ordered' => $index + $i
            ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $index + $i
            ];
        }

        return response()->json($arr, 200);
    }

    public function items(Request $request, $id)
    {


        $subCategory = SubCategory::find($id);

        //$data = Items::where('active', 1)->where('sub_category_id', $id);

        $market = Market::with('itemMarket')->whereHas('itemMarket', function ($query)   {
            $query->where('active', 1);
        })->where('category_id',$subCategory->category_id)
            ->where('sub_category_id', $id)
            ->OrderBy('ordered', 'asc')->get();

//        $data = $data
//            ->orWhere(function ($query) use ($market, $id) {
//                $query->whereIn('id', $market);
//
//            });
//        $data = $data->with(['subCategory' => function ($q) {
//            $q->OrderBy('ordered','asc');
//        }])->OrderBy('ordered', 'asc')->get();

        //dd($market);
        return view('Admin.SubCategory.items', [
            'subCategory' => $subCategory,
            'items' => $market,
            //'market' => Market::where('sub_category_id', $id)->get(),
            'category_id' => $subCategory->category_id,
        ]);

    }

}
