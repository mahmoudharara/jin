<?php

namespace App\Http\Controllers\web;

use App\Repositories\Sliders\ISlidersRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use App\AppsSlider;
use App\AppsModel;

class AppsSliderController extends Controller
{
    //

    public function index($id)
    {
        $slider = AppsModel::findOrFail($id);
        $data = AppsSlider::OrderBy('id', 'desc')->where('id',$id)->get();
        return view('Admin.Apps.Slider.view', [
            'data' => $data,
            'slider' => $slider
            ]);
    }

    public function add($id)
    {

        $slider = AppsModel::findOrFail($id);

        return view('Admin.Apps.Slider.add', ['slider' => $slider]);
    }

    public function show($id)
    {
//        $data = $this->obj->show($id);
        $data = AppsSlider::where('id', $id)->first();
        $apps = AppsModel::get();
        return view('Admin.Apps.Slider.edit', ['data' => $data, 'apps' => $apps]);
    }

    public function validateRequest(Request $request)
    {
        $this->validate($request, [
//              'text_ar' => 'required',

            'p_image' => 'required|mimes:gif,jpeg,png,jpg',
            's_image' => 'required|mimes:gif,jpeg,png,jpg',
        ], [
            /*'text_ar.required' => 'يرجى ادخال النص بالعربية',
            'text_tr.required' => 'يرجى ادخال النص بالتركية',*/

            'p_image.required' => 'يرجى رفع الصورة الأساسية',
            'p_image.mimes' => 'يرجى رفع الصورة الأساسية بالامتدادات (gif)',

            's_image.required' => 'يرجى رفع الصورة الثانوية',
            's_image.mimes' => 'يرجى رفع الصورة الثانوية بالامتدادات (gif)',
        ]);
    }


    public function update(Request $request, $id)
    {
//        dd($request->all());
        $this->validate($request, [
            'p_image' => 'mimes:gif,jpeg,png,jpg',
            's_image' => 'mimes:gif,jpeg,png,jpg',
        ], [
            's_image.mimes' => 'يرجى رفع الصورة الثانوية بالامتدادات (gif)',
            'p_image.mimes' => 'يرجى رفع الصورة الأساسية بالامتدادات (gif)',
        ]);
        $obj = AppsSlider::find($id);

        if($request->hasFile('p_image') and $request->file('p_image') != $request->old_p_image){
            $image = $request->file('p_image');
            $new_image = time()."_tr.".$request->file('p_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->p_image = $new_image;
        }


        if($request->hasFile('s_image') and $request->file('s_image') != $request->old_s_image){
            $image = $request->file('s_image');
            $new_image = time()."_tr.".$request->file('s_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->s_image = $new_image;
        }
        if (isset($request->active)) {
            $obj->active = 1;
        } else {
            $obj->active = 0;
        }
        $obj->save();
        return redirect()->route('slider.apps.view',$obj->apps_id)->with('success', 'تمت عملية التعديل بنجاح');

    }

    public function insert(Request $request, $id)
    {

        $this->validateRequest($request);

        $obj = new AppsSlider();

        $obj->apps_id = $id;

        if ($request->hasFile('s_image')) {
            $image = $request->file('s_image');
            $new_image = time() . "." . $request->file('s_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);


            $obj->s_image = $new_image;
        }


        if ($request->hasFile('p_image')) {
            $image = $request->file('p_image');
            $new_image = time() . "." . $request->file('p_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->p_image = $new_image;
        }
        if (isset($request->active)) {
            $obj->active = 1;
        } else {
            $obj->active = 0;
        }
        $obj->save();


        return redirect()->route('slider.apps.view',$id)->with('success', 'تمت عمليةالاضافة  بنجاح');

    }


    public function activation(Request $request)
    {

        $this->validate($request, [
            'id' => 'required|exists:sliders_offers,id',
//            'active' => 'required',
        ]);

        $obj = AppsSlider::find($request->id);

        if ($obj->is_active == 1) {
            $obj->is_active = 0;
            $obj->save();
            return 0;
        } else {
            $obj->is_active = 1;
            $obj->save();
            return 1;
        }


    }

    public function activation_all(Request $request)
    {
        $ids = $request->input('ids');
        foreach ($ids as $id) {
            $this->obj->activation($id, $request->type);
        }
        return 1;
    }

    public function delete(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:sliders_offers,id',
        ]);
        AppsSlider::where('id', $request->id)->delete();
    }


    public function delete_all(Request $request)
    {
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

}
