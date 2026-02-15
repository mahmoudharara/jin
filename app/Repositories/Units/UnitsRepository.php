<?php
namespace App\Repositories\Units;

use App\Units;
use Illuminate\Support\Facades\Auth;

class UnitsRepository implements IUnitsRepository {

    public function index()
    {
        // TODO: Implement index() method.

        return Units::OrderBy('id','desc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Units();
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        $obj->highest_quantity = $request->highest_quantity;
        $obj->amount_increase = $request->amount_increase;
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
        $obj = Units::find($id);
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        $obj->highest_quantity = $request->highest_quantity;
        $obj->amount_increase = $request->amount_increase;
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

        Units::where('id','=',$id)->delete();
    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.

        Units::whereIn('id',$id)->delete();
    }

    public function show($id)
    {
        return Units::where('id','=',$id)->get();
    }


    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Units::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Units::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }





}