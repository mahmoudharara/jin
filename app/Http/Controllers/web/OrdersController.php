<?php

namespace App\Http\Controllers\web;


use App\Repositories\Orders\IOrdersRepository;
use App\Providers\FCMServiceProvider;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\web\NotificationController;
use PDF;
use App\Units;
use App\Customer;
use App\Country;
use App\TimeWorking;
use App\TimeWorkingDaily;
use App\CustomerAddresses;
use App\Orders;
use App\Items;
use App\OrderItems;
use App\Locations;
use App\DeliveryTeam;
use App\StoreItemTransactions;
use App\CountryPlaces;
use App\Places;
use App\CustomerPlaces;

class OrdersController extends Controller
{
    //
    public $obj;

    public function __construct(IOrdersRepository $orders)
    {
        $this->obj = $orders;
        $this->FCM = new FCMServiceProvider();
    }


    public function InfoMap(Request $request){
        $customer = Customer::with(['address_data' => function($q){
            return $q->with('Places')->get();
        }])->where('id',$request->customer_id)->first();
        $order = Orders::find($request->order_id);

        $ids = CountryPlaces::where('country_id',$customer->country_id)->pluck('place_id');
        $places = Places::whereIn('id',$ids)->get();


        $html = "<table>";
        $html.= "<tr><td>رقم الطلبية: </td><td>".$order->id."</td></tr>";
        $html.= "<tr><td>الاسم: </td><td>".$customer->first_name." ".$customer->last_name."</td></tr>";
        $html.= "<tr><td>رقم الجوال: </td><td>".$customer->mobile."</td></tr>";

        foreach ($places as $place){
            foreach ($customer->address_data[0]->Places as $cc){
                if($cc->place_id == $place->id){
                    //$cc->details
                    $html.= "<tr><td>".$place->name_ar."</td><td>".$cc->details."</td></tr>";
                    break;
                }
            }
        }


        $id = $order->id; $s = $order->delivery_status;

        if($order->delivery_status == 0){
            $html.= "<tr><td>حالة الطلب: </td><td><select onchange='ch($id,this.value)' class='form-control' name='order_status'>
<option value='0' selected>".trans('panel.NotReady')."</option>
<option value='1' >".trans('panel.BeingProcessed')."</option>
<option value='2' >".trans('panel.InProgress')."</option>
<option value='3' >".trans('panel.Delivered')."</option>

</select> </td>";
        }elseif ($order->delivery_status == 1){
            $html.= "<tr><td>حالة الطلب: </td><td><select onchange='ch($id,this.value)' class='form-control' name='order_status'>
<option value='0' >".trans('panel.NotReady')."</option>
<option value='1' selected>".trans('panel.BeingProcessed')."</option>
<option value='2' >".trans('panel.InProgress')."</option>
<option value='3' >".trans('panel.Delivered')."</option>

</select> </td>";
        }elseif ($order->delivery_status == 2){
            $html.= "<tr><td>حالة الطلب: </td><td><select onchange='ch($id,this.value)' class='form-control' name='order_status'>
<option value='0' >".trans('panel.NotReady')."</option>
<option value='1' >".trans('panel.BeingProcessed')."</option>
<option value='2' selected>".trans('panel.InProgress')."</option>
<option value='3' >".trans('panel.Delivered')."</option>

</select> </td>";
        }else{
            $html.= "<tr><td>حالة الطلب: </td><td><select onchange='ch($id,this.value)' class='form-control' name='order_status'>
<option value='0' >".trans('panel.NotReady')."</option>
<option value='1' >".trans('panel.BeingProcessed')."</option>
<option value='2' >".trans('panel.InProgress')."</option>
<option value='3' selected>".trans('panel.Delivered')."</option>

</select> </td>";
        }

        $select = "<select class='form-control' onchange='ChangeDelivery($id,this.value)' name='delivery'>";
        $select.="<option value = '0'>".trans('panel.SelectTheConnector')." </option>";
        $delivers = DeliveryTeam::where('country_id',\auth()->user()->current_country)->whereIn('type',[1,2])->select('id', 'full_name','type')->get();
        foreach ($delivers as $deliver){
            if($deliver->id == $order->delivery_id ){
                $select.="<option selected value='".$deliver->id."'>".$deliver->full_name."</option>";
            }else{
                $select.="<option value='".$deliver->id."'>".$deliver->full_name."</option>";
            }

        }
        $select.="</select>";

        $html.= "<tr><td>".trans('panel.SelectTheConnector').": </td><td>".$select."</td></tr>";


        $html.="</table>";





        return response()->json($html);
    }

    public function OrdersDailyMap(Request $request){
        $data = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())
            ->with(['customer_data','location_data.location']);

        if (isset($request->extra_search) && $request->extra_search != 0) {
            $data = $data->where('order_time_id', $request->extra_search);
        }

        if (isset($request->location) && $request->location != 0) {
            $location = $request->location;
            $data = $data->whereHas('location_data', function ($query) use ($location) {
                $query->where('location_id', $location);
            });
        }

        if (isset($request->state) && $request->state != '') {
            $state = $request->state;
            $data = $data->where('delivery_status', $state);
        }


        /*$TimeWorking = TimeWorking::OrderBy('ordered', 'asc')->get();
        $TimeWorkingDaily = TimeWorkingDaily::where('country_id',\auth()->user()->current_country)->OrderBy('ordered', 'asc')->get();
        */
        $workingTime = TimeWorkingDaily::where('country_id',\auth()->user()->current_country)->get();

        $locations = Locations::where('country_id',\auth()->user()->current_country)->get();


        return view('Admin.Orders.view_daily_map',[
            'data'=>$data->get(),
            'workingTime' => $workingTime,
            'locations' => $locations
        ]);
    }



    public function index()
    {
        $data = $this->obj->index();

        /*foreach ($data as $row){
            if(!isset(json_decode($row->data)->time->time_from) or !isset(json_decode($row->data)->time->time_to)){
                echo $row->id;
            }
        }*/
        $collection['data'] = $data;


        return view('Admin.Orders.view', $collection);
    }

    public function getAllData(Request $request)
    {

        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');

        $roles = str_replace('[', '', auth()->user()->locations);
        $roles = str_replace(']', '', $roles);
        $loc = explode(',', $roles);

        $data = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->with(['customer_data', 'location_data', 'time_data', 'Items_data'])->whereNotIn('order_date', [Carbon::now()->format('Y-m-d'), Carbon::now()->addDay()->format('Y-m-d')])->OrderBy('id', 'desc');
        if (auth()->user()->locations != 1) {
            $data->WhereIn('location_id', DB::table('location_data')->WhereIn('location_id', $loc)->pluck('id')->toArray());
        }


        $all = $data->count();

        if ($length != -1) {
            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data->whereHas('customer_data', function ($query) use ($searchKey) {
                $query->whereRaw("concat(first_name, ' ', last_name) like '%$searchKey%'")
//               ->where('first_name',  'like', '%' . $searchKey . '%')
//               ->orWhere('last_name',  'like', '%' . $searchKey . '%')
                    ->orWhere('mobile', 'like', '%' . $searchKey . '%');
            });
        }
        if (isset($request->extra_search) && $request->extra_search != 0) {
            $data = $data->where('order_time_id', $request->extra_search);
        }

        if (isset($request->location) && $request->location != 0) {
            $location = $request->location;
            $data = $data->whereHas('location_data', function ($query) use ($location) {
                $query->where('location_id', $location);
            });
        }

        if (isset($request->state) && $request->state != '') {
            $state = $request->state;
            $data = $data->where('delivery_status', $state);
        }
        if (Auth::user()->locations != 1) {
            if (count(json_decode(Auth::user()->locations))) {
                $locations = json_decode(Auth::user()->locations);
                $data = $data = $data->whereHas('location_data', function ($query) use ($locations) {
                    $query->whereIn('location_id', $locations);
                });
            }
        }


        $data = $data->get()->sortBy(function ($p, $key) {
//            return json_decode($p->data)->time->time_from;

            if (json_decode($p->data)->time) {
                return json_decode($p->data)->time->time_from;
            }
            if (json_decode($p->data)->location) {
                return json_decode($p->data)->location->name;
            }
        });


        $data2['data'] = $data->values()->all();
        $data2['iTotalRecords'] = $all;
        $data2['iTotalDisplayRecords'] = $all;
        return $data2;
    }


    public function getAllDataDaily(Request $request)
    {

        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->with(['customer_data', 'location_data.location', 'time_data', 'Items_data', 'time_data_daily']);
        $counAllRemind = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 0);
        $counAllPrepared = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 1);
        $counAllInProccess = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 2);
        $counAllDeliverd = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 3);
        $counTomorroOrder = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay());
        if ($length != -1) {
//            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data->whereHas('customer_data', function ($query) use ($searchKey) {
                $query->whereRaw("concat(first_name, ' ', last_name) like '%$searchKey%'")
//               ->where('first_name',  'like', '%' . $searchKey . '%')
//               ->orWhere('last_name',  'like', '%' . $searchKey . '%')
                    ->orWhere('mobile', 'like', '%' . $searchKey . '%');
            });
        }
        if (isset($request->extra_search) && $request->extra_search != 0) {
            $data = $data->where('order_time_id', $request->extra_search);
        }

        if (isset($request->location) && $request->location != 0) {
            $location = $request->location;
            $data = $data->whereHas('location_data', function ($query) use ($location) {
                $query->where('location_id', $location);
            });
        }

        if (isset($request->state) && $request->state != '') {
            $state = $request->state;
            $data = $data->where('delivery_status', $state);
        }

        $locations = [];

        if (Auth::user()->role_id != 4 && Auth::user()->role_id != 5) {
            if (count(json_decode(Auth::user()->locations))) {
                $locations = json_decode(Auth::user()->locations);

            }
        } else {

            $locations = Locations::where('country_id', auth()->user()->current_country)->pluck('id')->toArray();
        }


            if (count($locations)) {
                $data = $data->whereHas('location_data', function ($query) use ($locations) {
                    $query->whereIn('location_id', $locations);
                });
                $counAllRemind = $counAllRemind->whereHas('location_data', function ($query) use ($locations) {
                    $query->whereIn('location_id', $locations);
                });

                $counAllPrepared = $counAllPrepared->whereHas('location_data', function ($query) use ($locations) {
                    $query->whereIn('location_id', $locations);
                });

                $counAllInProccess = $counAllInProccess->whereHas('location_data', function ($query) use ($locations) {
                    $query->whereIn('location_id', $locations);
                });
                $counAllDeliverd = $counAllDeliverd->whereHas('location_data', function ($query) use ($locations) {
                    $query->whereIn('location_id', $locations);
                });
                $counTomorroOrder = $counTomorroOrder->whereHas('location_data', function ($query) use ($locations) {
                    $query->whereIn('location_id', $locations);
                });
            }



        $data = $data->get()->sortBy(function ($p, $key) {
//            return json_decode($p->data)->time->time_from;

            if (json_decode($p->data)->time) {
                return json_decode($p->data)->time->time_from;
            }
        });;

//location_data.location
        $data2['iTotalRecords'] = count($data);
        $data2['iTotalDisplayRecords'] = 1;
        $data2['data'] = $data->values()->all();
        $data2['counAllOrder'] = count($data);
        $data2['counAllPrepared'] = $counAllPrepared->count();
        $data2['counAllInProccess'] =$counAllInProccess->count();
        $data2['counAllDeliverd'] = $counAllDeliverd->count();
        $data2['counAllRemind'] = $counAllRemind->count();
        $data2['counTomorroOrder'] = $counTomorroOrder->count();

        return $data2;
    }

    public function getAllDataTom(Request $request)
    {

        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->with(['customer_data', 'location_data.location', 'time_data', 'Items_data', 'time_data_daily']);

        $counAllRemind = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 0);
        $counAllPrepared = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 1);
        $counAllInProccess = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 2);
        $counAllDeliverd = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 3);
        $counDailyOrder= Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()) ;
        if ($length != -1) {
//            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data->whereHas('customer_data', function ($query) use ($searchKey) {
                $query->whereRaw("concat(first_name, ' ', last_name) like '%$searchKey%'")
//               ->where('first_name',  'like', '%' . $searchKey . '%')
//               ->orWhere('last_name',  'like', '%' . $searchKey . '%')
                    ->orWhere('mobile', 'like', '%' . $searchKey . '%');
            });
        }
        if (isset($request->extra_search) && $request->extra_search != 0) {
            $data = $data->where('order_time_id', $request->extra_search);
        }

        if (isset($request->location) && $request->location != 0) {
            $location = $request->location;
            $data = $data->whereHas('location_data', function ($query) use ($location) {
                $query->where('location_id', $location);
            });
        }

        if (isset($request->state) && $request->state != '') {
            $state = $request->state;
            $data = $data->where('delivery_status', $state);
        }
        $locations = [];
        if (Auth::user()->role_id != 4 && Auth::user()->role_id != 5) {
            if (count(json_decode(Auth::user()->locations))) {
                $locations = json_decode(Auth::user()->locations);

            }
        } else {

            $locations = Locations::where('country_id', auth()->user()->current_country)->pluck('id')->toArray();
        }

        if (count($locations)) {
            $data = $data->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });
            $counAllRemind = $counAllRemind->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });

            $counAllPrepared = $counAllPrepared->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });

            $counAllInProccess = $counAllInProccess->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });
            $counAllDeliverd = $counAllDeliverd->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });
            $counDailyOrder = $counDailyOrder->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });
        }


//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';

        $data = $data->get()->sortBy(function ($p, $key) {
//            return json_decode($p->data)->time->time_from;

            if (json_decode($p->data)->time) {
                return json_decode($p->data)->time->time_from;
            }
        });;


        $data2['iTotalRecords'] = count($data);
        $data2['iTotalDisplayRecords'] = 1;
        $data2['data'] = $data->values()->all();
        $data2['counAllOrder'] = count($data);
        $data2['counAllPrepared'] = $counAllPrepared->count();
        $data2['counAllInProccess'] =$counAllInProccess->count();
        $data2['counAllDeliverd'] = $counAllDeliverd->count();
        $data2['counAllRemind'] = $counAllRemind->count();
        $data2['counDailyOrder'] = $counDailyOrder->count();
        return $data2;
    }

    public function ordersTomorrow_new()
    {


        $data['orders'] = $this->obj->ordersDaily();
        $data['counAllOrder'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->count();
        $data['counDailyOrder'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->count();
        $data['counTomorroOrder'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->count();
        $data['counAllPrepared'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->where('delivery_status', 1)->count();
        $data['counAllInProccess'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->where('delivery_status', 2)->count();
        $data['counAllDeliverd'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->where('delivery_status', 3)->count();
        $data['counAllRemind'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->where('delivery_status', 0)->count();

        $TimeWorking = TimeWorking::OrderBy('ordered', 'asc')->get();
        $TimeWorkingDaily = TimeWorkingDaily::OrderBy('ordered', 'asc')->get();
//        $collection['workingTimeDaily'] = $data;
        $data['workingTime'] = $TimeWorking->merge($TimeWorkingDaily);
        $data['locations'] = Locations::where('country_id',\auth()->user()->current_country)->get();
        $data['deliveries'] = DeliveryTeam::where('country_id',\auth()->user()->current_country)->whereIn('type',[1,2])->select('id', 'full_name','type')->get();
        $data['makers'] = DeliveryTeam::where('country_id',\auth()->user()->current_country)->whereIn('type',[1,3])->select('id', 'full_name','type')->get();


        return view('Admin.Orders.view_tomorrow', $data);
    }


    public function getAllDataTomorrow(Request $request)
    {

        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->with(['customer_data', 'location_data.location', 'time_data', 'Items_data', 'time_data_daily']);
        if ($length != -1) {
            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data->whereHas('customer_data', function ($query) use ($searchKey) {
                $query->whereRaw("concat(first_name, ' ', last_name) like '%$searchKey%'")
//               ->where('first_name',  'like', '%' . $searchKey . '%')
//               ->orWhere('last_name',  'like', '%' . $searchKey . '%')
                    ->orWhere('mobile', 'like', '%' . $searchKey . '%');
            });
        }
        if (isset($request->extra_search) && $request->extra_search != 0) {
            $data = $data->where('order_time_id', $request->extra_search);
        }

        if (isset($request->location) && $request->location != 0) {
            $location = $request->location;
            $data = $data->whereHas('location_data', function ($query) use ($location) {
                $query->where('location_id', $location);
            });
        }

        $data2['iTotalRecords'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->count();
        $data2['iTotalDisplayRecords'] = $data2['iTotalRecords'];
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
        $data = $data->get()->sortBy(function ($p, $key) {
            if (json_decode($p->data)->time) {
                return json_decode($p->data)->time->time_from;
            }

        });


        $data2['data'] = $data->values()->all();;
        $data2['counAllOrder'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->count();

        return $data2;
    }

    public function ordersDaily()
    {

        $data['orders'] = $this->obj->ordersDaily();
        $data['counAllOrder'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->count();
        //dd($data['counAllOrder']);
        $data['counTomorroOrder'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->count();
        $data['counAllPrepared'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 1)->count();
        $data['counAllInProccess'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 2)->count();
        $data['counAllDeliverd'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 3)->count();
        $data['counAllRemind'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now())->where('delivery_status', 0)->count();

        $TimeWorking = TimeWorking::OrderBy('ordered', 'asc')->get();
        $TimeWorkingDaily = TimeWorkingDaily::where('country_id',\auth()->user()->current_country)->OrderBy('ordered', 'asc')->get();
//        $collection['workingTimeDaily'] = $data;
        $data['workingTime'] = $TimeWorking->merge($TimeWorkingDaily);
        $data['locations'] = Locations::where('country_id',\auth()->user()->current_country)->get();
        $data['deliveries'] = DeliveryTeam::where('country_id',\auth()->user()->current_country)->whereIn('type',[1,2])->select('id', 'full_name','type')->get();
        $data['makers'] = DeliveryTeam::where('country_id',\auth()->user()->current_country)->whereIn('type',[1,3])->select('id', 'full_name','type')->get();


        return view('Admin.Orders.viewDaily', $data);
    }

    public function ordersTomorrow()
    {

        $data['orders'] = $this->obj->ordersTomorrow();
        $data['counAllOrder'] = Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->whereDate('order_date', Carbon::now()->addDay())->count();

        $TimeWorking = TimeWorking::OrderBy('ordered', 'asc')->get();
        $TimeWorkingDaily = TimeWorkingDaily::where('country_id',\auth()->user()->current_country)->OrderBy('ordered', 'asc')->get();
        $data['workingTime'] = $TimeWorking->merge($TimeWorkingDaily);
        $data['locations'] = Locations::where('country_id',\auth()->user()->current_country)->get();

        return view('Admin.Orders.viewTomorrow', $data);
    }

    public function ordersDailyNarby()
    {
        $data = $this->obj->ordersDaily();

        $array15M = [];
        $array30M = [];
        foreach ($data as $item) {
            $now = Carbon::now();
//            $now = Carbon::parse("4:40:00");
//            $to = $item['time_data_daily']['time_to'];
            $to = json_decode($item->data)->time->time_to;

            $diffInMinutes = $now->diffInMinutes(Carbon::parse($to));


            if ($diffInMinutes <= 30) {
                $itemDataPush = $item['id'];
                array_push($array30M, $itemDataPush);
            } elseif ($diffInMinutes <= 15) {
                $itemDataPush = $item['id'];
                array_push($array15M, $itemDataPush);
            } else {

            }
            $array['array15M'] = $array15M;
            $array['array30M'] = $array30M;
            return $array;
        }
    }

    public function showItems($id)
    {
        $data = $this->obj->show($id);

        $ids = CountryPlaces::where('country_id',$data[0]->customer_data->country_id)->pluck('place_id');
        $places = Places::whereIn('id',$ids)->get();

        $ccc = Customer::with(['address_data' => function($q){
            return $q->with('Places')->get();
        }])->where('id','=',$data[0]->customer_data->id)->get();

        $total = 0.0;

        $times = TimeWorkingDaily::where('country_id',\auth()->user()->current_country)->get();
        $locations = Locations::where('country_id',\auth()->user()->current_country)->where('active', 1)->get();


        $customer = CustomerAddresses::find($data[0]->location_id);

        $location_customer = CustomerAddresses::
        where('customer_id', $data[0]->customer_id)
            ->where('location_id', $customer->location_id)
            ->get();


        foreach ($data[0]->Items_data as $val) {
            $total += $val->total_price;
        }
//dd($ccc[0]->address_data);
        return view('Admin.Orders.items', ['data' => $data[0], 'total' => $total,
            'times' => $times,
            'locations' => $locations,
            'location_customer' => $location_customer,
            'ccc' => $ccc,
            'places' => $places,
        ]);
    }

    public function ChangeOrderDate(Request $request)
    {
        $this->validate($request, [
            'order_id' => 'required|exists:orders,id',
            'order_date' => 'required',
        ]);


        $obj = Orders::find($request->order_id);
        $obj->order_date = date('Y-m-d', strtotime($request->order_date));
        $obj->save();

        return response()->json($obj->id, 200);
    }


    public function ChangeOrderTime(Request $request)
    {
        $this->validate($request, [
            'order_id' => 'required|exists:orders,id',
            'order_time_id' => 'required|exists:working_time_daily,id',
        ]);

        $time = TimeWorkingDaily::where('id', $request->order_time_id)->first();

        $obj = Orders::find($request->order_id);
        $obj->order_time_id = $time->id;
        $old_json = json_decode($obj->data);
        $obj->data = json_encode([
            'location' => $old_json->location,
            'time' => $time
        ]);

        $obj->save();

        return response()->json($obj->id, 200);
    }

    public function ChangeOrderLocation(Request $request)
    {
        $this->validate($request, [
            'order_id' => 'required|exists:orders,id',
            'location_customer_id' => 'required|exists:customer_addresses,id',
        ]);

        $location = CustomerAddresses::find($request->location_customer_id);

        $obj = Orders::find($request->order_id);
        $obj->location_id = $request->location_customer_id;
        $old_json = json_decode($obj->data);
        $obj->data = json_encode([
            'location' => $location,
            'time' => $old_json->time
        ]);

        $obj->save();

        return response()->json($obj->id, 200);
    }

    public function ChangeOrderDeliveryPrice(Request $request , $id)
    {
        $this->validate($request, [
            'delivery_price' => 'required',
        ]);


        $obj = Orders::FindOrFail($id);
        $obj->delivery_price = $request->delivery_price;
        $obj->save();

        return redirect()->back();
    }


    public function itemsSale($id)
    {
        $data = $this->obj->show($id);

        $total = 0.0;
        $checkedOrder = 0;

        foreach ($data[0]->Items_data as $val) {
            $total += $val->total_price;
        }
        $dataCheck = OrderItems::where('order_id', $id)
//            ->where('is_checked', '!=', 'quantity')
            ->whereRaw('is_checked != quantity')
            ->get();


        if (count($dataCheck)) {
            $checkedOrder = 0;
        } else {
            $checkedOrder = 1;
        }
        return view('Admin.Orders.itemsSale', ['data' => $data[0], 'total' => $total, 'checkedOrder' => $checkedOrder
        ]);
    }

    public function Live(Request $request)
    {
        //return 1;
        $filed = $request->field;
        try {
            $obj = Orders::find($request->order_id);
            $obj->$filed = $request->value;
            $obj->save();

            try{
                $oo = new NotificationController();
                $status = 2;
                if($filed == 'maker_id'){
                    $status = 1;
                }
                $oo->SendAjaxOrderStatusDelevery($obj->$filed,$obj->id,$status);
            }catch (\Exception $e){

            }



        } catch (\Exception $e) {
            return -1;
        }

    }

    public function checkQuantity(Request $request)
    {

        $item = Items::where('barcode', $request->parcode)->first();
//        dd($item->id);
        $data = OrderItems::where('item_id', $item->id)->where('order_id', $request->order_id)->first();


        if ($data['quantity'] == $data['is_checked']) {
            return response()->json(['state' => 0, 'data' => $data]);
        } else {
            $check = 0;
            $quantity = $data['quantity'];
            $data->is_checked = $data['is_checked'] + 1;
            $data->save();
            if ($quantity == $data['is_checked']) {
                $check = 1;
            }
            $dataCheck = OrderItems::where('order_id', $request->order_id)
//            ->where('is_checked', '!=', 'quantity')
                ->whereRaw('is_checked != quantity')
                ->get();


            if (count($dataCheck)) {
                $checkedOrder = 0;
            } else {
                $checkedOrder = 1;
            }
            return response()->json(['state' => 1, 'data' => $data, 'check' => $check, 'checkedIsDoneOrder' => $checkedOrder]);
        }


    }

    public function ExportPDF($id)
    {
        $data = $this->obj->show($id);
        $total = 0.0;
        foreach ($data[0]->Items_data as $val) {
            $total += $val->total_price;
        }
        $pdf = PDF::loadView('Admin.Orders.pdf', ['data' => $data[0], 'total' => $total]);
        //$pdf->save(storage_path().'_filename.pdf');

        return $pdf->stream('document.pdf');
    }

    public function delete(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:orders,id',
        ]);
        $this->obj->delete($request->id);
    }

    /*  public function validateRequest(Request $request){
          $this->validate($request,[
              'text_ar' => 'required',
              'text_tr' => 'required',
              'image_ar' => 'required|mimes:jpeg,png,jpg',
              'image_tr' => 'required|mimes:jpeg,png,jpg',
          ],[
              'text_ar.required' => 'يرجى ادخال النص بالعربية',
              'text_tr.required' => 'يرجى ادخال النص بالتركية',

              'image_ar.required' => 'يرجى رفع الصورة بالعربية',
              'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (png,jpeg,jpg)',

              'image_tr.required' => 'يرجى رفع الصورة بالتركية',
              'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (png,jpeg,jpg)',
          ]);
      }


      public function insert(Request $request){
          $this->validateRequest($request);

          $this->obj->store($request);

          return redirect()->route('orders.view')->with('success','تمت عملية الاضافة بنجاح');

      }

      public function update(Request $request,$id){
          $this->validate($request,[
              'text_ar' => 'required',
              'text_tr' => 'required',
              'image_ar' => 'mimes:jpeg,png,jpg',
              'image_tr' => 'mimes:jpeg,png,jpg',
          ],[
              'text_ar.required' => 'يرجى ادخال النص بالعربية',
              'text_tr.required' => 'يرجى ادخال النص بالتركية',

              'image_ar.mimes' => 'يرجى رفع الصورة بالعربية بالامتدادات (png,jpeg,jpg)',
              'image_tr.mimes' => 'يرجى رفع الصورة بالتركية بالامتدادات (png,jpeg,jpg)',
          ]);

          $this->obj->update($request,$id);

          return redirect()->route('orders.view')->with('success','تمت عملية التعديل بنجاح');

      }



      public function activation(Request $request){
          $this->validate($request,[
              'id' => 'required|exists:orders,id',
              'active' => 'required',
          ]);

          if($request->active == 1){
              return $this->obj->activation($request->id,0);
          }else{
              return $this->obj->activation($request->id,1);
          }

      }

      public function activation_all(Request $request){
          $ids = $request->input('ids');
          foreach ($ids as $id){
              $this->obj->activation($id,$request->type);
          }
          return 1;
      }

      public function delete(Request $request){
          $this->validate($request,[
              'id' => 'required|exists:orders,id',
          ]);
          $this->obj->delete($request->id);
      }


      public function delete_all(Request $request){
          $ids = $request->input('ids');
          $this->obj->deleteSelected($ids);
          return 1;
      }*/
    public function printBilling(Request $request, $id)
    {
//        $data['id'] = $id;
        $data = $this->obj->show($id);
        $total = 0.0;
        foreach ($data[0]->Items_data as $key => $val) {
            $allData = json_decode($val['data'], true);

            $unit = Units::find($allData['unit_id']);
            $data[0]['Items_data'][$key]['unit'] = $unit->name_ar;
            $total += $val->total_price;
        }


        $logo = Country::with('apps')->where('id', $request->input('contry_id'))->first();


        //dd(auth()->user()->current_country);

        return view('billing', ['data' => $data[0], 'logo_print' => $logo->apps->print_image]);
    }

    public function printBillings()
    {
//        $data['id'] = $id;

        $orders = Orders::with(['customer_data', 'location_data', 'time_data', 'Items_data'])->whereDate('created_at', Carbon::today())->get();
        $total = 0.0;

        foreach ($orders as $key => $val) {
            foreach ($val['Items_data'] as $key2 => $qq) {
                $allData = json_decode($qq->data, true);
                $unit = Units::find($allData['unit_id']);
                $orders[$key]['Items_data'][$key2]['unit'] = $unit->name_ar;
//                   $qq['Items_data'][$key2]['unit']
                $total += $qq->total_price;
            }

            $orders[$key]['sum'] = $total;

        }


        return view('billings', ['datas' => $orders]);
    }

    public function getAll($active = 1)
    {
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');

        $s_type = $request->get('s_type');

        if($s_type == 2){
            $data = Items::with('category')->where('active', 1)
                ->where('country_id', auth()->user()->current_country)
                ->orderBy('id', 'desc');
        }elseif($s_type == 3){
            $data = Items::with('category')->where('active', 0)
                ->where('country_id', auth()->user()->current_country)
                ->orderBy('id', 'desc');
        }else{
            $data = Items::with('category')
                ->where('country_id', auth()->user()->current_country)
                ->orderBy('id', 'desc');
        }

        if ($length != -1) {
            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data->where(function ($query) use ($searchKey) {
                $query->where('name_ar', 'like', '%' . $searchKey . '%')
                    ->orWhere('name_tr', 'like', '%' . $searchKey . '%')
                    ->orWhere('barcode', 'like', '%' . $searchKey . '%');
            });


        }
        $count = Items::where('active', $active)
            ->where('country_id', auth()->user()->current_country)
            ->get()->count();
        $data2['iTotalRecords'] = $count;
        $data2['iTotalDisplayRecords'] = $count;
        $data2['data'] = $data->get();
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
//        $data =$data->get();

        return $data2;
    }

    public function deleteItem(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:order_items,id',
        ]);
        $dataItem = OrderItems::find($request->id);
        $dataOrder = Orders::find($dataItem->order_id);
        $newTotalBefore = $dataOrder['total_before'] - $dataItem['total_price'];
        $newTotal = $dataOrder['total'] - $dataItem['total_price'] - $dataOrder['discount'];

        $dataOrder->total_before = $newTotalBefore;
        $dataOrder->total = $newTotal;
        $dataOrder->save();

        $location_data = CustomerAddresses::where('id', $dataOrder->location_id)->first();
        $locationsData = Locations::where('id', $location_data->location_id)->first();

        $objStoreItemTransactions = new StoreItemTransactions;
        $objStoreItemTransactions->item_id = $dataItem->item_id;
        $objStoreItemTransactions->transaction_type_id = 8;
        $objStoreItemTransactions->amount = $dataItem->quantity;
        $objStoreItemTransactions->location_id = $locationsData->id;
        $objStoreItemTransactions->order_id = $dataItem->order_id;
        $objStoreItemTransactions->save();

        $dataItem->delete();


    }

    public function updateItem(Request $request)
    {


//        $this->validate($request,[
//            'id' => 'required|exists:order_items,id',
//        ]);
        DB::beginTransaction();

        try {
            $dataItem = OrderItems::find($request->id);
            $dataSaved = json_decode($dataItem['data']);
            $newQuantaty = $request->value;
            if ($dataSaved->discount_price != 0) {
                $newTotalPrice = $request->value * $dataSaved->discount_price;
            } else {
                $newTotalPrice = $request->value * $dataSaved->price;
            }

            $dataItem->quantity = $newQuantaty;
            $dataItem->total_price = $newTotalPrice;
            $dataItem->save();
            $dataOrder = Orders::find($dataItem->order_id);
            $newTotalBefore = $dataOrder['total_before'] - $dataItem['total_price'] + $newTotalPrice;
            $newTotal = $dataOrder['total_before'] - $dataItem['total_price'] + $newTotalPrice - $dataOrder['discount'];
            $dataOrder->total_before = $newTotalBefore;
            $dataOrder->total = $newTotal;
            $dataOrder->save();
            DB::commit();
            return 1;
        } catch
        (\Error $e) {
            DB::rollback();
            return -1;
        }
//
    }

    public function updateDeliveryStatus(Request $request)
    {
        $order = Orders::find($request->id);
        if ($request->state == 1 && $order->delivery_status == 1) {
            $order->delivery_status = 0;
            $request->state = 0;
        } else {
            $order->delivery_status = $request->state;
        }


        $order->save();
        $data['counAllPrepared'] = Orders::whereDate('order_date', Carbon::now())->where('delivery_status', 1)->count();
        $data['counAllInProccess'] = Orders::whereDate('order_date', Carbon::now())->where('delivery_status', 2)->count();
        $data['counAllDeliverd'] = Orders::whereDate('order_date', Carbon::now())->where('delivery_status', 3)->count();
        $data['counAllRemind'] = Orders::whereDate('order_date', Carbon::now())->where('delivery_status', 0)->count();
        $data['state'] = $request->state;


        $this->FCM->updateStateOrder($request->id, intval($request->state));
        $oo = new NotificationController();
        $oo->SendAjaxOrderStatus($request->id, intval($request->state));
        return $data;
    }
}
