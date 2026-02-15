<?php

namespace App\Http\Controllers\web;

use App\Repositories\Sliders\ISlidersRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use App\SlidersOffer;
use App\Category;

class SlidersOfferController extends Controller
{
    //
    public $obj;

    public function __construct(ISlidersRepository $sliders)
    {
        $this->obj = $sliders;
    }

    public function index()
    {
        $data = SlidersOffer::OrderBy('id', 'desc')->get();
        return view('Admin.SlidersOffer.view', ['data' => $data]);
    }

    public function add()
    {
        $categories = Category::get();

        return view('Admin.SlidersOffer.add', ['categories' => $categories]);
    }

    public function show($id)
    {
//        $data = $this->obj->show($id);
        $data = SlidersOffer::where('id', $id)->first();
        $categories = Category::get();
        return view('Admin.SlidersOffer.edit', ['data' => $data, 'categories' => $categories]);
    }

    public function validateRequest(Request $request)
    {
        $this->validate($request, [
//              'text_ar' => 'required',
            'customer_type' => 'required',
            'image_ar' => 'required|mimes:gif,jpeg,png,jpg',
            'image_tr' => 'required|mimes:gif,jpeg,png,jpg',
        ], [
            /*'text_ar.required' => 'يرجى ادخال النص بالعربية',
            'text_tr.required' => 'يرجى ادخال النص بالتركية',*/

            'image_ar.required' => 'يرجى رفع الصورة بالعربية',
            'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (gif)',

            'image_tr.required' => 'يرجى رفع الصورة بالتركية',
            'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (gif)',
        ]);
    }


    public function update(Request $request, $id)
    {
//        dd($request->all());
        $this->validate($request, [
            'image_ar' => 'mimes:gif,jpeg,png,jpg',
            'image_tr' => 'mimes:gif,jpeg,png,jpg',
        ], [
            'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (gif)',
            'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (gif)',
        ]);
        $obj = SlidersOffer::find($id);

        $obj->type = $request->offerType;
        $obj->customer_type = $request->customer_type;
        if ($request->offerType == "1") {

            $obj->url = $request->link;
        } elseif ($request->offerType == "2") {
            $obj->section_id = $request->category_id;
        } else {
            $obj->item_ids = $request->item_id;
        }
        if ($request->hasFile('image_ar')) {
            $image = $request->file('image_ar');
            $new_image = time() . "." . $request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath . '/' . $new_image);
            $img = Image::make($destinationPath . '/' . $new_image);
            $img->fit(intval($width / 2), intval($height / 2));

            $obj->image_ar = $new_image;
        }


        if ($request->hasFile('image_tr')) {
            $image = $request->file('image_tr');
            $new_image = time() . "." . $request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath . '/' . $new_image);
            $img = Image::make($destinationPath . '/' . $new_image);
            $img->fit(intval($width / 2), intval($height / 2));

            // save image
            //$new_img = $img->save($destinationPath.'/'.$new_image);

            //$path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }
        if (isset($request->active)) {
            $obj->is_active = 1;
        } else {
            $obj->is_active = 0;
        }
        $obj->save();
        return redirect()->route('slidersOffer.view')->with('success', 'تمت عملية التعديل بنجاح');

    }

    public function insert(Request $request)
    {


        $this->validateRequest($request);

        $obj = new SlidersOffer();
        $obj->type = $request->offerType;
        $obj->customer_type = $request->customer_type;
        if ($request->offerType == 1) {
            $obj->url = $request->link;
        } elseif ($request->offerType == 2) {
            $obj->section_id = $request->category_id;
        } else {
            $obj->item_ids = $request->item_id;
        }
        if ($request->hasFile('image_ar')) {
            $image = $request->file('image_ar');
            $new_image = time() . "." . $request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath . '/' . $new_image);
            $img = Image::make($destinationPath . '/' . $new_image);
            $img->fit(intval($width / 2), intval($height / 2));

            $obj->image_ar = $new_image;
        }


        if ($request->hasFile('image_tr')) {
            $image = $request->file('image_tr');
            $new_image = time() . "." . $request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath . '/' . $new_image);
            $img = Image::make($destinationPath . '/' . $new_image);
            $img->fit(intval($width / 2), intval($height / 2));

            // save image
            //$new_img = $img->save($destinationPath.'/'.$new_image);

            //$path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }
        if (isset($request->active)) {
            $obj->is_active = 1;
        } else {
            $obj->is_active = 0;
        }
        $obj->save();


        return redirect()->route('slidersOffer.view')->with('success', 'تمت عمليةالاضافة  بنجاح');

    }


    public function activation(Request $request)
    {

        $this->validate($request, [
            'id' => 'required|exists:sliders_offers,id',
//            'active' => 'required',
        ]);

        $obj = SlidersOffer::find($request->id);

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
        SlidersOffer::where('id', $request->id)->delete();
    }


    public function delete_all(Request $request)
    {
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

}
