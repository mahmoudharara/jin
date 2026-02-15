<?php

namespace App\Http\Controllers\web;

use App\Category;
use App\Items;
use App\Repositories\Products\IProductsRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class ProductsController extends Controller
{
    //
    public $obj;

    public function __construct(IProductsRepository $products)
    {
        $this->obj = $products;
    }

    public function index(){
        $data = $this->obj->index();
        return view('Admin.Products.view',['data'=>$data]);
    }

    public function getItem(Request $request){

        $items = Items::where('category_id',$request->category_id)->where('active',1)->get();
        $data= "";
        $data.= '<option value="0" selected  disabled>الصنف ...</option>';
        foreach ($items as $item){
            $data.="<option value='".$item->id."' >".$item->name_ar."</option>";
        }

        return $data;
    }

    public function show_add_page(){
        $categories = Category::get();
        return view('Admin.Products.add',['categories'=>$categories]);
    }

    public function show($id){
        $categories = Category::get();
        $data = $this->obj->show($id);
        $items = Items::where('category_id',$data[0]->category_id)->where('active',1)->get();
        return view('Admin.Products.edit',[
            'categories'=>$categories,
            'items'=>$items,
            'data'=>$data[0]
        ]);
    }

    public function validateRequest(Request $request){
        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required',
            'category_id' => 'required',
            'item_id' => 'required',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',

        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'category_id.required' => 'يرجى اختيار التصنيف',
            'item_id.required' => 'يرجى اختيار الصنف',
            'price.required' => 'يرجى ادخال السعر',
            'price.numeric' => 'السعر يجب ان يكون رقم',
            'discount_price.numeric' => 'السعر بعد الخصم يجب ان يكون رقم',

        ]);
    }


    public function insert(Request $request){
        $this->validateRequest($request);

        $this->obj->store($request);

        return redirect()->route('products.view')->with('success','تمت عملية الاضافة بنجاح');

    }

    public function update(Request $request,$id){
        $this->validateRequest($request);

        $this->obj->update($request,$id);

        return redirect()->route('products.view')->with('success','تمت عملية التعديل بنجاح');

    }



    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:products,id',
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
            'id' => 'required|exists:products,id',
        ]);
        $this->obj->delete($request->id);
    }


    public function delete_all(Request $request){
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

}
