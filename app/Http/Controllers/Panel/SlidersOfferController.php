<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\SlidersOffer;

use App\Repositories\Panel\SlidersOfferRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SlidersOfferController extends CrudController
{
    public $obj;
    protected $model = SlidersOffer::class;
    protected $module = 'panel';
    protected $resource = 'SlidersOffer';
//    protected $request = Country::class;
    protected $repositoryClass =SlidersOfferRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }
    
}