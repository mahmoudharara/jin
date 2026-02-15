<?php

namespace App\Http\Controllers\web;

use App\Repositories\Features\IFeaturesRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class FeaturesController extends Controller
{
    //
    public $obj;

    public function __construct(IFeaturesRepository $features)
    {
        $this->obj = $features;
    }

    public function index(){
        $data = $this->obj->index();
        return view('Admin.Features.view',['data'=>$data]);
    }

    public function show($id){
        $data = $this->obj->show($id);
        return view('Admin.Features.edit',['data'=>$data[0]]);
    }

    public function validateRequest(Request $request){
        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required',
            'image_ar' => 'required|mimes:jpeg,png,jpg',
            'image_tr' => 'required|mimes:jpeg,png,jpg',
        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',

            'image_ar.required' => 'يرجى رفع الصورة بالعربية',
            'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (png,jpeg,jpg)',

            'image_tr.required' => 'يرجى رفع الصورة بالتركية',
            'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (png,jpeg,jpg)',
        ]);
    }


    public function insert(Request $request){
        $this->validateRequest($request);

        $this->obj->store($request);

        return redirect()->route('features.view')->with('success','تمت عملية الاضافة بنجاح');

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

            'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (png,jpeg,jpg)',
            'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (png,jpeg,jpg)',
        ]);

        $this->obj->update($request,$id);

        return redirect()->route('features.view')->with('success','تمت عملية التعديل بنجاح');

    }



    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:features,id',
            'active' => 'required',
        ]);

        if($request->active == 1){
            return $this->obj->activation($request->id,0);
        }else{
            return $this->obj->activation($request->id,1);
        }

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
            'id' => 'required|exists:features,id',
        ]);
        $this->obj->delete($request->id);
    }


    public function delete_all(Request $request){
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

}
