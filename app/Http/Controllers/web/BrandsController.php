<?php

namespace App\Http\Controllers\web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

use App\Brands;



class BrandsController extends Controller
{
    //
    public $obj;


    public function index(){
        $data = Brands::where('country_id',auth()->user()->current_country)->get();

        return view('Admin.Brands.view',['data'=>$data]);
    }

    public function AddPage(){

        return view('Admin.Brands.add');
    }

    public function show($id){

        $data = Brands::where('id',$id)->first();
        return view('Admin.Brands.edit',['data'=>$data]);
    }

    public function insert(Request $request){

        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required',

            'image_ar' => 'required|mimes:jpeg,png,jpg',
            'image_tr' => 'required|mimes:jpeg,png,jpg',
        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',

            'image_ar.required' => 'يرجى رفع الصورة الكبيرة بالعربية',
            'image_tr.required' => 'يرجى رفع الصورة الكبيرة بالتركية',
            'image_ar.mimes' => 'يرجى رفع الصورة الكبيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_tr.mimes' => 'يرجى رفع الصورة الكبيرة بالتركية بالامتدادات (png,jpeg,jpg)',

        ]);

        $obj = new Brands();
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        $obj->country_id = auth()->user()->current_country;
        //where('country_id',auth()->user()->current_country)

        if($request->hasFile('image_ar') ){
            $image = $request->file('image_ar');
            $new_image = time()."_ar.".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }

        if($request->hasFile('image_tr') ){
            $image = $request->file('image_tr');
            $new_image = time()."_tr.".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }

        $obj->save();

        return redirect()->route('brands.view')->with('success','تمت عملية الاضافة بنجاح');

    }


    public function update(Request $request,$id){

        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required',
            'image_ar' => 'mimes:jpeg,png,jpg',
            'image_tr' => 'mimes:jpeg,png,jpg',

        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',

            'image_ar.mimes' => 'يرجى رفع الصورة الكبيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_tr.mimes' => 'يرجى رفع الصورة الكبيرة بالتركية بالامتدادات (png,jpeg,jpg)',
            'image_sm_ar.mimes' => 'يرجى رفع الصورة الصغيرة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_sm_tr.mimes' => 'يرجى رفع الصورة الصغيرة بالتركية بالامتدادات (png,jpeg,jpg)',
        ]);

        $obj = Brands::find($id);
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;


        if($request->hasFile('image_ar') and $request->file('image_ar') != $request->old_image_ar){
            $image = $request->file('image_ar');
            $new_image = time()."_ar.".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }

        if($request->hasFile('image_tr') and $request->file('image_tr') != $request->old_image_tr){
            $image = $request->file('image_tr');
            $new_image = time()."_tr.".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }


        $obj->save();

        return redirect()->route('brands.view')->with('success','تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:brands,id',
        ]);
        Brands::where('id','=',$request->id)->delete();
    }

    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:brands,id',
            'active' => 'required',
        ]);

        if($request->active == 1){
            $obj = Brands::find($request->id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }else{
            $obj = Brands::find($request->id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }

    }

    public function Sorted(Request $request){
        $arr = array();
        for($i=0; $i < count($request->page_id_array); $i++) {
            $res = DB::table('brands')->where('id', $request->page_id_array[$i])->update([
                'ordered' => $i
            ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $i
            ];
        }

        return response()->json($arr,200);
    }

}
