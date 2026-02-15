<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Category;

use App\Repositories\Panel\CategoryRepository;
use App\Repositories\Panel\SubCategoryRepository;
use App\SubCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use View;
class SubCategoryController extends CrudController
{
    public $obj;
    protected $model = SubCategory::class;
    protected $module = 'panel';
    protected $resource = 'SubCategory';
//    protected $request = Country::class;
    protected $repositoryClass =SubCategoryRepository::class;


    public function appendsToPayload($array = [])
    {
        return [];
    }

    public function find($id)
    {
        $item = $this->repository->find($id);
        $data['items'] = $item['market'];

        $view  = View::make('panel.SortItem.partials.prouduct_items',$data )->render();
        dd($data);
        if ($item)
            return $this->response_api(true, trans('messages.done_successfully'), $view);

        return  $this->response_api(false, trans('messages.done_successfully'), [ ]);
    }
}
