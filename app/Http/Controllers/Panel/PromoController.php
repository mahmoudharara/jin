<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Promo;

use App\Repositories\Panel\PromoRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PromoController extends CrudController
{
    public $obj;
    protected $model = Promo::class;
    protected $module = 'panel';
    protected $resource = 'Promo';
//    protected $request = Country::class;
    protected $repositoryClass =PromoRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }
    
}