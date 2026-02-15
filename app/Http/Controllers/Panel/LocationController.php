<?php

namespace App\Http\Controllers\Panel;


use App\Http\Controllers\CrudController;

use App\Locations;
use App\Orders;

use App\Repositories\Panel\LocationRepository;
use App\Repositories\Panel\OrderRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;

class LocationController extends CrudController
{
    protected $model = Locations::class;
    protected $module = 'panel';
    protected $resource = 'locations';
//    protected $request = Country::class;
    protected $repositoryClass = LocationRepository::class;


    public function appendsToPayload($array = [])
    {

//        $data['countries'] = Country::query()->withTranslation()->get();
        return [];
    }

    public function find($id)
    {
        $data['items'] = Locations::query()->with('works_time.time_data')->find($id);

        $view = View::make('panel.orders.partials.options-time',$data)->render();
        if ($data)
            return $this->response_api(true, trans('messages.done_successfully'),$view);

        return  $this->response_api(false, trans('messages.done_successfully'), [ ]);
    }

}
