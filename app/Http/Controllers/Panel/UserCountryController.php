<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\User;

use App\Repositories\Panel\UserCountryRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserCountryController extends CrudController
{
    protected $model = User::class;
    protected $module = 'panel';
    protected $resource = 'UserCountry';
//    protected $request = Country::class;
    protected $repositoryClass = UserCountryRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

}