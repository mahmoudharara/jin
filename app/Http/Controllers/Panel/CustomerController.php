<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Orders;

use App\Repositories\Panel\CustomerRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerController extends CrudController
{
    protected $model = Customer::class;
    protected $module = 'panel';
    protected $resource = 'customer';
//    protected $request = Country::class;
    protected $repositoryClass = CustomerRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

}