<?php
namespace App\Repositories\Category;

use App\Category;
use Illuminate\Support\Facades\Auth;

class CategoryRepository implements ICategoryRepository {

    public function index()
    {
        // TODO: Implement index() method.

        return Category::where('type',1)
            ->where('country_id',auth()->user()->current_country)
            ->OrderBy('ordered','asc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Category();
        $obj->name_ar = $request->name_ar ? $request->name_ar : '';
        $obj->name_tr = $request->name_tr? $request->name_tr : '';
        $obj->lang = $request->lang;
        $obj->type = 1;
        //->where('country_id',auth()->user()->current_country)
        $obj->country_id = auth()->user()->current_country;

        if($request->hasFile('p_image') ){
        $image = $request->file('p_image');
        $new_image = time()."_p_image.".$request->file('p_image')->getClientOriginalExtension();
        $destinationPath = public_path('/files');
        $path = $image->move($destinationPath, $new_image);
        $obj->p_image = $new_image;
        }

        if($request->hasFile('s_image') ){
            $image = $request->file('s_image');
            $new_image = time()."_s_image.".$request->file('s_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->s_image = $new_image;
        }

        if($request->hasFile('p_image_sm') ){
            $image = $request->file('p_image_sm');
            $new_image = time()."_p_image_sm.".$request->file('p_image_sm')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->p_image_sm = $new_image;
        }

        if($request->hasFile('s_image_sm') ){
            $image = $request->file('s_image_sm');
            $new_image = time()."_s_image_sm.".$request->file('s_image_sm')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->s_image_sm = $new_image;
        }

        $obj->save();
        return $obj;
    }

    public function update($request,$id)
    {
        // TODO: Implement update() method.
        $obj = Category::find($id);
        $obj->name_ar = $request->name_ar ? $request->name_ar : '';
        $obj->name_tr = $request->name_tr? $request->name_tr : '';
        $obj->lang = $request->lang;
        $obj->type = 1;
        if($request->hasFile('p_image') and $request->file('p_image') != $request->old_p_image){
            $image = $request->file('p_image');
            $new_image = time()."_p_image.".$request->file('p_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->p_image = $new_image;
        }

        if($request->hasFile('s_image') and $request->file('s_image') != $request->old_s_image){
            $image = $request->file('s_image');
            $new_image = time()."_s_image.".$request->file('s_image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->s_image = $new_image;
        }

        if($request->hasFile('p_image_sm') and $request->file('image_sm_ar') != $request->old_p_image_sm){
            $image = $request->file('p_image_sm');
            $new_image = time()."_p_image_sm.".$request->file('p_image_sm')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->p_image_sm = $new_image;
        }

        if($request->hasFile('s_image_sm') and $request->file('s_image_sm') != $request->old_s_image_sm){
            $image = $request->file('s_image_sm');
            $new_image = time()."_s_image_sm.".$request->file('s_image_sm')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->s_image_sm = $new_image;
        }
        $obj->save();
        return $obj;
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.

        Category::where('id','=',$id)->delete();
    }

    public function show($id)
    {
        return Category::where('id','=',$id)->get();
    }

    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Category::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Category::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }
}
