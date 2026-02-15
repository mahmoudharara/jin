<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Items;

use App\Repositories\Panel\ItemRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ItemController extends CrudController
{
    protected $model = Items::class;
    protected $module = 'panel';
    protected $resource = 'ActiveItem';
//    protected $request = Country::class;
    protected $repositoryClass = ItemRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

}