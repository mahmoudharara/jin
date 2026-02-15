<?php

namespace App\Http\Controllers\web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Providers\FCMServiceProvider;

use App\Country;
use App\AppsModel;
use App\Places;
use App\CountryPlaces;



class CountryController extends Controller
{
    //
    public $obj;

    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
    }

    public function index(){
        $data = Country::with('apps')->get();
        return view('Admin.Country.view',['data'=>$data]);
    }

    public function AddPage(){

        if(Config::get('app.locale') == 'ar'){
            $select = ['id','name_ar as name_ar'];
        }elseif(Config::get('app.locale') == 'tr'){
            $select = ['id','name_tr as name_ar'];
        }else{
            $select = ['id','name_en as name_ar'];
        }

        $places = Places::select($select)->get();
        $apps = AppsModel::all();
        return view('Admin.Country.add',[
            'apps' => $apps,
            'places' => $places
        ]);
    }

    public function show($id){

        $config = DB::table('app_config')->where('country_id',$id)->first();
        if(Config::get('app.locale') == 'ar'){
            $select = ['id','name_ar as name_ar'];
        }elseif(Config::get('app.locale') == 'tr'){
            $select = ['id','name_tr as name_ar'];
        }else{
            $select = ['id','name_en as name_ar'];
        }

        $places = Places::select($select)->get();
        $apps = AppsModel::all();
        $data = Country::with('places')->where('id',$id)->first();


        return view('Admin.Country.edit',[
            'data'=>$data,
            'apps' => $apps,
            'places' => $places,
            'config' => json_decode($config->close_data)
        ]);
    }

    public function insert(Request $request){
        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required',
            'intro_state' => 'required',
            'p_currency' => 'required',
            's_currency' => 'required',
            'short_name' => 'required',
//            's_lang' => 'required',
            'p_lang' => 'required',
            'app_id' => 'required',
            'places' => 'required',

        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'intro_state.required' => 'يرجى ادخال مقدمة الدولة',
            'p_currency.required' => 'يرجى ادخال اسم العملة الأساسية',
            's_currency.required' => 'يرجى ادخال اسم العملة الثانوية',
            'short_name.required' => 'يرجى ادخال اختصار الدولة',
            'places.required' => 'يرجى اختيار العناوين',

        ]);

        $obj = new Country();
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        $obj->intro_state = $request->intro_state;
        $obj->p_currency = $request->p_currency;
        $obj->s_currency = $request->s_currency;
        $obj->short_name = $request->short_name;
        $obj->s_lang = $request->s_lang;
        $obj->p_lang = $request->p_lang;
        $obj->app_id = $request->app_id;

        $obj->save();
            if($obj){

                foreach ($request->places as $row){
                    $insert[] = [
                        'place_id' => $row,
                        'country_id' => $obj->id
                    ];
                }

            }
        $new_image = "";
        if($request->hasFile('image') ){
            $image = $request->file('image');
            $new_image = time().".".$request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);

        }


        $config = [
            'image' => $new_image,
            'link' => !empty($request->link) ? $request->link : "",
            'status' => isset($request->status) ? 1 : 0
        ];
        DB::table('app_config')->insert([
           'close_day' => 'NotFound',
           'country_id' => $obj->id,
            'close_data' => json_encode($config)
        ]);

        $this->FCM->closeAppsNew($config,$obj->id);

        return redirect()->route('country.view')->with('success','تمت عملية الاضافة بنجاح');

    }


    public function update(Request $request,$id){

        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required',
            'intro_state' => 'required',
            'p_currency' => 'required',
            's_currency' => 'required',
            'short_name' => 'required',
//            's_lang' => 'required',
            'p_lang' => 'required',
            'app_id' => 'required',
            'places' => 'required',

        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'intro_state.required' => 'يرجى ادخال مقدمة الدولة',
            'p_currency.required' => 'يرجى ادخال اسم العملة الأساسية',
            's_currency.required' => 'يرجى ادخال اسم العملة الثانوية',
            'short_name.required' => 'يرجى ادخال اختصار الدولة',
            'places.required' => 'يرجى اختيار العناوين',

        ]);

        $obj = Country::find($id);
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        $obj->intro_state = $request->intro_state;
        $obj->p_currency = $request->p_currency;
        $obj->s_currency = $request->s_currency;
        $obj->short_name = $request->short_name;
        $obj->s_lang = $request->s_lang;
        $obj->p_lang = $request->p_lang;
        $obj->app_id = $request->app_id;
        $obj->save();

        if($obj){
            CountryPlaces::where('country_id',$id)->delete();
            foreach ($request->places as $row){
                $insert[] = [
                    'place_id' => $row,
                    'country_id' => $obj->id
                ];
            }

            CountryPlaces::insert($insert);

        }

        $new_image = "";
        if($request->hasFile('image') and $request->file('image') != $request->old_image){
            $image = $request->file('image');
            $new_image = time().".".$request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $old_image = explode('/',$request->old_image);
        }

        $config = [
          'image' => $new_image,
            'link' => !empty($request->link) ? $request->link : "",
          'status' => isset($request->status) ? 1 : 0
        ];

        DB::table('app_config')->where('country_id', $id)->update([
            'close_data' => json_encode($config)
        ]);

        $this->FCM->closeAppsNew($config,$id);

        return redirect()->route('country.view')->with('success','تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:country,id',
        ]);
        Country::where('id','=',$request->id)->delete();
        CountryPlaces::where('country_id',$request->id)->delete();

        $this->FCM->closeAppsNew(null,$request->id);
    }
//
//    public function activation(Request $request){
//        $this->validate($request,[
//            'id' => 'required|exists:Country,id',
//            'active' => 'required',
//        ]);
//
//        if($request->active == 1){
//            $obj = Country::find($request->id);
//            $obj->active = 0;
//            $obj->save();
//            return 0;
//        }else{
//            $obj = Country::find($request->id);
//            $obj->active = 1;
//            $obj->save();
//            return 1;
//        }
//
//    }
//
//    public function Sorted(Request $request){
//        $arr = array();
//        for($i=0; $i < count($request->page_id_array); $i++) {
//            $res = DB::table('Country')->where('id', $request->page_id_array[$i])->update([
//                'ordered' => $i
//            ]);
//            $arr[] = [
//                'id' => $request->page_id_array[$i],
//                'ordered' => $i
//            ];
//        }
//
//        return response()->json($arr,200);
//    }

}
