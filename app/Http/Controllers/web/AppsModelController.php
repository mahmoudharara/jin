<?php

namespace App\Http\Controllers\web;

use App\AppsModel;
use App\Country;
use App\AppsCountry;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Providers\FCMServiceProvider;



class AppsModelController extends Controller
{
    //

    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
    }
    public function index(){


        $data = AppsModel::all();
        //dd($data);
        return view('Admin.Apps.view',['data'=>$data]);
    }

    public function AddPage(){
        $country = Country::all();
        return view('Admin.Apps.add',[
            'country' => $country
        ]);
    }

    public function show($id){
        //$country = Country::all();
        $data = AppsModel::where('id',$id)->first();
        return view('Admin.Apps.edit',[
            'data'=>$data,
            //'country' => $country
        ]);
    }

    public function insert(Request $request){

        $this->validate($request,[
            'name' => 'required',
            'location_times' => 'required',
           // 'country.*' => 'required',
//            's_lang' => 'required',
//            'p_lang' => 'required',
//            's_details' => 'required',
//            'p_details' => 'required',
            'image' => 'required|mimes:jpeg,png,jpg',
            'print_image' => 'required|mimes:jpeg,png,jpg',
        ],[
            'name.required' => 'يرجى ادخال الاسم ',
            'image.required' => 'يرجى رفع الشعار',
            'image.mimes' => 'يرجى رفع الشعار بالامتدادات (png,jpeg,jpg)',

            'print_image.required' => 'يرجى رفع لوجو الطباعة ',
            'print_image.mimes' => 'يرجى رفع لوجو الطباعة بالامتدادات (png,jpeg,jpg)',

        ]);

        $code = time().rand(1,15);
        $obj = new AppsModel();
        $obj->name = $request->name;
        $obj->location_times = $request->location_times;
//        $obj->s_details = $request->s_details;
//        $obj->p_details = $request->p_details;
//        $obj->s_lang = $request->s_lang;
//        $obj->p_lang = $request->p_lang;
        $obj->code = $code;

        if($request->hasFile('image') ){
            $image = $request->file('image');
            $new_image = time()."_ar.".$request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image = $new_image;
        }
        if($request->hasFile('print_image') ){
            $image = $request->file('print_image');
            $new_image = time()."_.".$request->file('print_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->print_image = $new_image;
        }

        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }


        try {
            foreach ($request->virsion as $key=>$value){
                $new_image = "";

                    if($request->hasFile('images')){
                        $image = $request->file('images')[$key];
                        $new_image = time().".".$image->getClientOriginalExtension();
                        $destinationPath = public_path('/files');
                        $path = $image->move($destinationPath, $new_image);

                    }

                $json[] = [
                    'image' => $new_image,
                    'link' => !empty($request->link[$key]) ? $request->link[$key] : "",
                    'virsion' => !empty($request->virsion[$key]) ? $request->virsion[$key] : "",
                    'status' => isset($request->status[$key]) ? 1 : 0
                ];

            }
            $obj->close_data = json_encode($json);
            $this->FCM->closeAppsNewByVersion($json,$code);
        }catch (\Exception $e){

        }




        $obj->save();



        return redirect()->route('apps.view')->with('success','تمت عملية الاضافة بنجاح');

    }


    public function update(Request $request,$id){


        $this->validate($request,[
            'name' => 'required',
            'location_times' => 'required',
            //'country.*' => 'required',
//            's_lang' => 'required',
//            'p_lang' => 'required',
//            's_details' => 'required',
//            'p_details' => 'required',
            'image' => 'nullable|mimes:jpeg,png,jpg',
            'print_image' => 'nullable|mimes:jpeg,png,jpg',
        ],[
            'name.required' => 'يرجى ادخال الاسم بالعربية',
            'image.required' => 'يرجى رفع الصورة الكبيرة بالعربية',
            'image.mimes' => 'يرجى رفع الشعار بالامتدادات (png,jpeg,jpg)',

            'print_image.required' => 'يرجى رفع لوجو الطباعة ',
            'print_image.mimes' => 'يرجى رفع لوجو الطباعة بالامتدادات (png,jpeg,jpg)',

        ]);

        $obj = AppsModel::FindOrFail($id);
        $obj->name = $request->name;
        $obj->location_times = $request->location_times;
//        $obj->s_details = $request->s_details;
//        $obj->p_details = $request->p_details;
//        $obj->s_lang = $request->s_lang;
//        $obj->p_lang = $request->p_lang;
//        $obj->code = time().rand(1,15);

        if($request->hasFile('image') and $request->file('image') != $request->old_image){
            $image = $request->file('image');
            $new_image = time()."_tr.".$request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image = $new_image;
        }

        if($request->hasFile('print_image') and $request->file('print_image') != $request->old_print_image){
            $image = $request->file('print_image');
            $new_image = time()."_.".$request->file('print_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->print_image = $new_image;
        }

        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }

        try {
        foreach ($request->virsion as $key=>$value){
            $new_image = $request->old_images_name[$key];

                if($request->hasFile('images') and $request->file('images')[$key] != $request->old_images[$key] ){
                    $image = $request->file('images')[$key];
                    $new_image = time().".".$image->getClientOriginalExtension();
                    $destinationPath = public_path('/files');
                    $path = $image->move($destinationPath, $new_image);

                }


            $json[] = [
                'image' => !is_null($new_image) ? $new_image : "",
                'link' => !empty($request->link[$key]) ? $request->link[$key] : "",
                'virsion' => !empty($request->virsion[$key]) ? $request->virsion[$key] : "",
                'status' => isset($request->status[$key]) ? 1 : 0
            ];


        }
        //dd($json);
        $obj->close_data = (isset($json) and !empty($json)) ? json_encode($json) : $obj->close_data;



        }catch (\Exception $e){
            //dd($e->getMessage());
        }

        //dd($fb);

        $obj->save();
        $this->FCM->closeAppsNewByVersion($json,$obj->code);
//        if($obj){
//            AppsCountry::where('apps_id',$id)->delete();
//            foreach ($request->country as $row){
//                $insert[] = [
//                    'apps_id' => $obj->id,
//                    'country_id' => $row
//                ];
//            }
//
//            AppsCountry::insert($insert);
//
//        }

        return redirect()->route('apps.view')->with('success','تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:apps,id',
        ]);
        AppsModel::where('id','=',$request->id)->delete();
    }

    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:apps,id',
            'active' => 'required',
        ]);

        if($request->active == 1){
            $obj = AppsModel::find($request->id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }else{
            $obj = AppsModel::find($request->id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }

    }


}
