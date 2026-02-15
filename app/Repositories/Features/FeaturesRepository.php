<?php
namespace App\Repositories\Features;

use App\Features;
use Illuminate\Support\Facades\Auth;

class FeaturesRepository implements IFeaturesRepository {

    public function index()
    {
        // TODO: Implement index() method.

        return Features::where('country_id',auth()->user()->current_country)
        ->OrderBy('id','desc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Features();
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        //->where('country_id',auth()->user()->current_country)
        $obj->country_id = auth()->user()->current_country;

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
        $obj = Features::find($id);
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

        Features::where('id','=',$id)->delete();
    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.

        Features::whereIn('id',$id)->delete();
    }

    public function show($id)
    {
        return Features::where('id','=',$id)->get();
    }


    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Features::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Features::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }





}
