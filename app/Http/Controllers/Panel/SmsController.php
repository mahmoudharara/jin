<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Contacts;

use App\Repositories\Panel\SmsRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SmsController extends CrudController
{
    public $obj;
    protected $model = Contacts::class;
    protected $module = 'panel';
    protected $resource = 'Sms';
//    protected $request = Country::class;
    protected $repositoryClass =SmsRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }
    
}