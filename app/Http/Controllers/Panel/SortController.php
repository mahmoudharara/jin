<?php

namespace App\Http\Controllers\Panel;


use App\Category;
use App\Http\Controllers\CrudController;

use App\Locations;

use App\Market;
use App\Repositories\Panel\CategoryRepository;
use App\Repositories\Panel\StorsRepository;
use App\SubCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use View;

class SortController extends CrudController
{
    protected $model = Category::class;
    protected $module = 'panel';
    protected $resource = 'SortItem';
//    protected $request = Country::class;
    protected $repositoryClass = CategoryRepository::class;


    public function appendsToPayload($array = [])
    {

        $data['categories'] = Category::query()->where('country_id', auth()->user()->current_country)->where('active', '1')
            ->OrderBy('ordered', 'asc')->get();
//        $data['categories'] = [];

        return $data;
    }

    public function category(Request $request)
    {

        for ($i = 0; $i < count($request->items) - 1; $i++) {
            Category::where('id', $request->items[$i]['id'])->update([
                'ordered' => $request->items[$i]['new_order']
            ]);

        }
        return $this->response_api(true, trans('message.sort_sucsses'));
    }

    public function subCategory(Request $request)
    {

        for ($i = 0; $i < count($request->items); $i++) {
            SubCategory::where('id', $request->items[$i]['id'])->update([
                'ordered' => $request->items[$i]['new_order']
            ]);

        }
        return $this->response_api(true, trans('message.sort_sucsses'));
    }

    public function find($id)
    {


        $item = $this->repository->find($id);
        $data['items'] = $item['Sub_category_data'];
        $view = View::make('panel.SortItem.partials.sub_category_items', $data)->render();
        if ($item)
            return $this->response_api(true, trans('messages.done_successfully'), $view);

        return $this->response_api(false, trans('messages.done_successfully'), []);
    }

    public function subCategoryProduct(Request $request, $sub_category_id)
    {


        $item = Market::where('sub_category_id', $sub_category_id)->where('category_id', $request->category_id)->OrderBy('ordered', 'asc')->get();
        $data['items'] = $item;

        $view = View::make('panel.SortItem.partials.prouduct_items', $data)->render();
        if ($item)
            return $this->response_api(true, trans('messages.done_successfully'), $view);

        return $this->response_api(false, trans('messages.done_successfully'), []);
    }

    public function product(Request $request)
    {

        for ($i = 0; $i < count($request->items); $i++) {
            Market::where('sub_category_id', $request->sub_category_id)->where('category_id', $request->category_id)->
            where('id', $request->items[$i]['id'])->update([
                'ordered' => $request->items[$i]['new_order']
            ]);

        }
        return $this->response_api(true, trans('message.sort_sucsses'));
    }
}
