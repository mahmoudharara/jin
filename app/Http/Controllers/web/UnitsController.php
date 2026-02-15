<?php

namespace App\Http\Controllers\web;

use App\Repositories\Units\IUnitsRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class UnitsController extends Controller
{
    //
    public $obj;

    public function __construct(IUnitsRepository $units)
    {
        $this->obj = $units;
    }

    public function index(){
        $data = $this->obj->index();
        return view('Admin.Units.view',['data'=>$data]);
    }

    public function show($id){
        $data = $this->obj->show($id);
        return view('Admin.Units.edit',['data'=>$data[0]]);
    }

    public function validateRequest(Request $request){
        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required',
            'highest_quantity' => 'required|numeric',
            'amount_increase' => 'required|numeric',
        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',

            'highest_quantity.required' => 'يرجى ادخال الكمية المسموحة',
            'amount_increase.required' => 'يرجى ادخال مقدار الزيادة',

            'highest_quantity.numeric' => 'الكمية المسموحة يجب أن تكون رقم',
            'amount_increase.numeric' => 'مقدار الزيادة يجب أن يكون رقم',
        ]);
    }


    public function insert(Request $request){
        $this->validateRequest($request);

        $this->obj->store($request);

        return redirect()->route('units.view')->with('success','تمت عملية الاضافة بنجاح');

    }

    public function update(Request $request,$id){
        $this->validateRequest($request);

        $this->obj->update($request,$id);

        return redirect()->route('units.view')->with('success','تمت عملية التعديل بنجاح');

    }



    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:units,id',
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
            'id' => 'required|exists:units,id',
        ]);
        $this->obj->delete($request->id);
    }


    public function delete_all(Request $request){
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

}
