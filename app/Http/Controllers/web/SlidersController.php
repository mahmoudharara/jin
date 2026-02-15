<?php

namespace App\Http\Controllers\web;

use App\Repositories\Sliders\ISlidersRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class SlidersController extends Controller
{
    //
    public $obj;

    public function __construct(ISlidersRepository $sliders)
    {
        $this->obj = $sliders;
    }

    public function index(){
        $data = $this->obj->index();
        return view('Admin.Sliders.view',['data'=>$data]);
    }

    public function show($id){
        $data = $this->obj->show($id);
        return view('Admin.Sliders.edit',['data'=>$data[0]]);
    }

    public function validateRequest(Request $request){
        $this->validate($request,[
           /* 'text_ar' => 'required',
            'text_tr' => 'required',*/
            'image_ar' => 'required|mimes:gif,jpeg,png,jpg',
            'image_tr' => 'mimes:gif,jpeg,png,jpg',
        ],[
            /*'text_ar.required' => 'يرجى ادخال النص بالعربية',
            'text_tr.required' => 'يرجى ادخال النص بالتركية',*/

            'image_ar.required' => 'يرجى رفع الصورة بالعربية',
            'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (gif)',

            'image_tr.required' => 'يرجى رفع الصورة بالتركية',
            'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (gif)',
        ]);
    }


    public function insert(Request $request){
        $this->validateRequest($request);

        $this->obj->store($request);

        return redirect()->route('sliders.view')->with('success','تمت عملية الاضافة بنجاح');

    }

    public function update(Request $request,$id){
        $this->validate($request,[
           /* 'text_ar' => 'required',
            'text_tr' => 'required',*/
            'image_ar' => 'mimes:gif,jpeg,png,jpg',
            'image_tr' => 'mimes:gif,jpeg,png,jpg',
        ],[
            /*'text_ar.required' => 'يرجى ادخال النص بالعربية',
            'text_tr.required' => 'يرجى ادخال النص بالتركية',*/

            'image_ar.required' => 'يرجى رفع الصورة بالعربية',
            'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (gif)',

            'image_tr.required' => 'يرجى رفع الصورة بالتركية',
            'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (gif)',
        ]);

        $this->obj->update($request,$id);

        return redirect()->route('sliders.view')->with('success','تمت عملية التعديل بنجاح');

    }



    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:sliders,id',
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
            'id' => 'required|exists:sliders,id',
        ]);
        $this->obj->delete($request->id);
    }


    public function delete_all(Request $request){
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

}
