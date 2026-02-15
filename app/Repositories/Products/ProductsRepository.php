<?php
namespace App\Repositories\Products;

use App\Products;
use Illuminate\Support\Facades\Auth;

class ProductsRepository implements IProductsRepository {

    public function index()
    {
        // TODO: Implement index() method.

        return Products::OrderBy('id','desc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Products();
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;

        $obj->category_id = $request->category_id;
        $obj->item_id = $request->item_id;
        $obj->price = $request->price;
        if($request->discount_price){
            $obj->discount_price = $request->discount_price;
        }else{
            $obj->discount_price = 0;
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
        $obj = Products::find($id);
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        $obj->category_id = $request->category_id;
        $obj->item_id = $request->item_id;
        $obj->price = $request->price;
        if($request->discount_price){
            $obj->discount_price = $request->discount_price;
        }else{
            $obj->discount_price = 0;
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

        Products::where('id','=',$id)->delete();
    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.

        Products::whereIn('id',$id)->delete();
    }

    public function show($id)
    {
        return Products::where('id','=',$id)->get();
    }


    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Products::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Products::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }





}