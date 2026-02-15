<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Country;

use App\Repositories\Panel\CountryRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CountryController extends CrudController
{
    protected $model = Country::class;
    protected $module = 'panel';
    protected $resource = 'Country';
//    protected $request = Country::class;
    protected $repositoryClass = CountryRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

}