<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\AppsModel;

use App\Repositories\Panel\AppsRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AppsModelController extends CrudController
{
    public $obj;
    protected $model = AppsModel::class;
    protected $module = 'panel';
    protected $resource = 'Apps';
//    protected $request = Country::class;
    protected $repositoryClass =AppsRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }
    

}