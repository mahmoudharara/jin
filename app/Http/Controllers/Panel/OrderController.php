<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Orders;

use App\Repositories\Panel\OrderRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends CrudController
{
    protected $model = Orders::class;
    protected $module = 'panel';
    protected $resource = 'orders';
//    protected $request = Country::class;
    protected $repositoryClass = OrderRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

}
