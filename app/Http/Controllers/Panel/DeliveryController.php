<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\DeliveryTeam;

use App\Repositories\Panel\DeliveryRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DeliveryController extends CrudController
{
    public $obj;
    protected $model = DeliveryTeam::class;
    protected $module = 'panel';
    protected $resource = 'DeliveryTeam';
//    protected $request = Country::class;
    protected $repositoryClass =DeliveryRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }
    
}