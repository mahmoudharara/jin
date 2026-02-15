<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Locations;

use App\Repositories\Panel\StorsRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StorsController extends CrudController
{
    protected $model = Locations::class;
    protected $module = 'panel';
    protected $resource = 'Stors';
//    protected $request = Country::class;
    protected $repositoryClass = StorsRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

}