<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Role;

use App\Repositories\Panel\RoleRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RoleController extends CrudController
{
    protected $model = Role::class;
    protected $module = 'panel';
    protected $resource = 'Role';
//    protected $request = Country::class;
    protected $repositoryClass = RoleRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

}