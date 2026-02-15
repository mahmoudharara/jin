<?php

namespace App\Http\Controllers\Panel;


use App\Category;
use App\Http\Controllers\CrudController;
use App\Repositories\Panel\CategoryRepository;
use Illuminate\Http\Request;

class CategoryController extends CrudController
{
    public $obj;
    protected $model = Category::class;
    protected $module = 'panel';
    protected $resource = 'category';
//    protected $request = Country::class;
    protected $repositoryClass = CategoryRepository::class;


    public function appendsToPayload($array = [])
    {
//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

    public function activation(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:category,id',
            'active' => 'required',
        ]);

        if ($request->active == 1) {
            return $this->obj->activation($request->id, 0);
        } else {
            return $this->obj->activation($request->id, 1);
        }

    }

}