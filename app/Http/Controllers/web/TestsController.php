<?php

namespace App\Http\Controllers\web;

use App\Repositories\Category\ICategoryRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class TestsController extends Controller
{
    //
    public $obj;

    public function __construct(ICategoryRepository $category)
    {
        $this->obj = $category;
    }

    public function index(){
        $data = $this->obj->index();
        return view('Admin.Category.view',['data'=>$data]);
    }

    public function show($id){
        $data = $this->obj->show($id);
        return view('Admin.Category.edit',['data'=>$data[0]]);
    }


    public function update(Request $request,$id){

        $this->validate($request,[
            'name_ar' => 'required',
            'name_tr' => 'required'
        ],[
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
        ]);

        $this->obj->update($request,$id);

        return redirect()->route('category.view')->with('success','تمت عملية التعديل بنجاح');

    }

}
