<?php

namespace App\Http\Controllers\web;

use App\Orders;
use App\Repositories\Promo\IPromoRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class PromoController extends Controller
{
    //
    public $obj;

    public function __construct(IPromoRepository $promo)
    {
        $this->obj = $promo;
    }

    public function details(Request $request){
        $data = Orders::with('customer_data')->where('id_promo',$request->id)->get();
        $html="";
        $i=1;
        foreach ($data as $item){
            $html.="<tr><td>".($i++)."</td><td>".$item->customer_data->first_name." ".$item->customer_data->last_name."</td><td>".$item->customer_data->mobile."</td><td>".$item->order_date."</td></tr>";

        }

        return response()->json($html,200);
    }

    public function index(){
        $data = $this->obj->index();
        return view('Admin.Promo.view',['data'=>$data]);
    }

    public function show($id){
        $data = $this->obj->show($id);
        return view('Admin.Promo.edit',['data'=>$data[0]]);
    }

    public function insert(Request $request){

        $this->validate($request,[
            'codetext' => 'required',
            'discount' => 'required|numeric',
            'type' => 'required',
            'date_from' => 'required|date',
            'date_to' => 'required|date',
        ],[
            'codetext.required' => 'يرجى ادخال كود الخصم',
            'discount.required' => 'يرجى ادخال قيمة الخصم',
            'discount.numeric' => 'يرجى ادخال قيمة الخصم',
            'type.required' => 'يرجى اختيار النوع',
            'date_from.required' => 'يرجى ادخال التاريخ من',
            'date_to.required' => 'يرجى ادخال التاريخ إلى',
            'date_from.date' => 'يرجى ادخال التاريخ من',
            'date_to.date' => 'يرجى ادخال التاريخ إلى',

            ]);

        $this->obj->store($request);

        return redirect()->route('promo.view')->with('success','تمت عملية الاضافة بنجاح');

    }


    public function update(Request $request,$id){

        $this->validate($request,[
            'codetext' => 'required',
            'discount' => 'required|numeric',
            'type' => 'required',
            'date_from' => 'required|date',
            'date_to' => 'required|date',
        ],[
            'codetext.required' => 'يرجى ادخال كود الخصم',
            'discount.required' => 'يرجى ادخال قيمة الخصم',
            'numeric.required' => 'يرجى ادخال قيمة الخصم',
            'type.required' => 'يرجى اختيار النوع',
            'date_from.required' => 'يرجى ادخال التاريخ من',
            'date_to.required' => 'يرجى ادخال التاريخ إلى',
            'date_from.date' => 'يرجى ادخال التاريخ من',
            'date_to.date' => 'يرجى ادخال التاريخ إلى',

        ]);

        $this->obj->update($request,$id);

        return redirect()->route('promo.view')->with('success','تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:promo_code,id',
        ]);
        $this->obj->delete($request->id);
    }

    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:promo_code,id',
            'active' => 'required',
        ]);

        if($request->active == 1){
            return $this->obj->activation($request->id,0);
        }else{
            return $this->obj->activation($request->id,1);
        }

    }

}
