<?php
namespace App\Repositories\Sliders;

use App\Sliders;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;

class SlidersRepository implements ISlidersRepository {

    public function index()
    {
        // TODO: Implement index() method.

        return Sliders::
        where('country_id',\auth()->user()->current_country)
        ->OrderBy('id','desc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Sliders();
        $obj->text_ar = $request->text_ar ? $request->text_ar : '';
        $obj->text_tr = $request->text_tr? $request->text_tr : '';
        $obj->country_id = \auth()->user()->current_country;


        if($request->hasFile('image_ar') ){
            $image = $request->file('image_ar');
            $new_image = time().".".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath.'/'.$new_image);
            $img = Image::make($destinationPath.'/'.$new_image);
            $img->fit(intval($width/2),intval($height/2));

            // save image
            //$new_img = $img->save($destinationPath.'/'.$new_image);

            //$path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }


       /* if($request->hasFile('image_ar') ){
            $image = $request->file('image_ar');
            $new_image = time()."_ar.".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }*/

        if($request->hasFile('image_tr') ){
            $image = $request->file('image_tr');
            $new_image = time().".".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath.'/'.$new_image);
            $img = Image::make($destinationPath.'/'.$new_image);
            $img->fit(intval($width/2),intval($height/2));

            // save image
            //$new_img = $img->save($destinationPath.'/'.$new_image);

            //$path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }
/*
        if($request->hasFile('image_tr') ){
            $image = $request->file('image_tr');
            $new_image = time()."_tr.".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }*/
        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }
        $obj->user_id = Auth::id();
        $obj->save();
        return $obj;
    }

    public function update($request,$id)
    {
        // TODO: Implement update() method.
        $obj = Sliders::find($id);
//        $obj->text_ar = $request->text_ar;
//        $obj->text_tr = $request->text_tr;
        $obj->text_ar = $request->text_ar ? $request->text_ar : '';
        $obj->text_tr = $request->text_tr? $request->text_tr : '';



        if($request->hasFile('image_ar') and $request->file('image_ar') != $request->old_image_ar){
            $image = $request->file('image_ar');
            $new_image = time().".".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath.'/'.$new_image);
            $img = Image::make($destinationPath.'/'.$new_image);
            $img->fit(intval($width/2),intval($height/2));

            // save image
            $new_img = $img->save($destinationPath.'/'.$new_image);
            $old_image = explode('/',$request->old_image_ar);
            unlink(public_path('/files').'/'.end($old_image));
            $obj->image_ar = $new_image;
        }

       /*
        if($request->hasFile('image_ar') and $request->file('image_ar') != $request->old_image_ar){
            $image = $request->file('image');
            $new_image = time()."_ar.".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }*/


        if($request->hasFile('image_tr') and $request->file('image_tr') != $request->old_image_tr){
            $image = $request->file('image_tr');
            $new_image = time().".".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath.'/'.$new_image);
            $img = Image::make($destinationPath.'/'.$new_image);
            $img->fit(intval($width/2),intval($height/2));

            // save image
            $new_img = $img->save($destinationPath.'/'.$new_image);
            $old_image = explode('/',$request->old_image_tr);
            unlink(public_path('/files').'/'.end($old_image));
            $obj->image_tr = $new_image;
        }

        /*if($request->hasFile('image_tr') and $request->file('image_tr') != $request->old_image_tr){
            $image = $request->file('image');
            $new_image = time()."_tr.".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }*/
        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }

        $obj->save();
        return $obj;
    }


    public function delete($id)
    {
        // TODO: Implement delete() method.

        Sliders::where('id','=',$id)->delete();
    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.

        Sliders::whereIn('id',$id)->delete();
    }

    public function show($id)
    {
        return Sliders::where('id','=',$id)->get();
    }


    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Sliders::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Sliders::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }





}
