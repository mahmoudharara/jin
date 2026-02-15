<?php

namespace App\Http\Controllers\web;

use App\Providers\SMSServiceProvider;
use Carbon\Carbon;
use App\Orders;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class InvoicesController extends Controller
{
    //

  public function viewInvoice($date){
    if(is_null($date))
      $date = date('Y-m-d');
    else
      $date = date('Y-m-d',strtotime($date));

    $areas = DB::table('customer_addresses')->whereIn('location_id',DB::table('locations')
      ->where('country_id',auth()->user()->current_country)->pluck('id'))->pluck('id');

//    if($request->areas){
//      $areas = DB::table('customer_addresses')->whereIn('location_id',$request->areas)->pluck('id');
//    }

    //return env('SYSTEM_URL').'/invoices/view/'.date.'/'.serialize()

  }



    public function index($date){

      //return $request->areas;


      if(is_null($date))
        $date = date('Y-m-d');
      else
        $date = date('Y-m-d',strtotime($date));

        $areas = DB::table('customer_addresses')->whereIn('location_id',DB::table('locations')
          ->where('country_id',auth()->user()->current_country)->pluck('id'))->pluck('id');


//        if($request->areas){
//          $areas = DB::table('customer_addresses')->whereIn('location_id',$request->areas)->pluck('id');
//        }

        //return $areas;

        $ids = [];
        foreach (DB::table('items')->select('id')->get('id') as $item){
            $ids[] = $item->id;
        }




        $invoice = DB::table('order_items')
          ->select('order_items.*','items.name_ar','items.image as item_image','items.unit_name_ar as u_name','orders.order_date','orders.location_id')
          ->join('items','items.id','=','order_items.item_id')
            ->join('units','units.id','=','items.unit_id')
            ->join('orders','orders.id','=','order_items.order_id')
            ->whereIn('order_items.item_id',$ids)
            ->whereDate('orders.order_date',$date)
            ->where('order_items.deleted_at',null)
            ->where('orders.deleted_at',null)
            ->where('orders.deleted_at',null)
            ->whereIn('orders.location_id',$areas)
          ->selectRaw("(Select sum(order_items.quantity) from order_items where orders.deleted_at IS NULL and order_items.item_id = items.id and orders.id = order_items.order_id) as total_quantity")

            ->groupBy('order_items.item_id')
            ->get();



        //dd($invoice);

        return view('Admin.Reports.Invoices.view',['data'=>$invoice,'date'=>$date]);
    }


    public function print($date){

        $date = date('Y-m-d',strtotime($date));

        $ids = [];
        foreach (DB::table('items')->select('id')->get('id') as $item){
            $ids[] = $item->id;
        }
        $invoice = DB::table('order_items')->select('order_items.*','items.name_ar','items.image as item_image','units.name_ar as u_name','orders.order_date')->
        join('items','items.id','=','order_items.item_id')
            ->join('units','units.id','=','items.unit_id')
            ->join('orders','orders.id','=','order_items.order_id')
            ->whereIn('order_items.item_id',$ids)
            ->where('orders.order_date',$date)
            ->where('order_items.deleted_at',null)
            ->where('orders.deleted_at',null)
            ->selectRaw("(Select sum(order_items.quantity) from order_items where orders.deleted_at IS NULL and order_items.item_id = items.id and order_items.order_date = '".$date."') as total_quantity")

            ->groupBy('order_items.item_id')
            ->get();

        /*DB::table('order_items')->select('order_items.*','items.name_ar','items.image as item_image','units.name_ar as u_name','orders.order_date')->
        join('items','items.id','=','order_items.item_id')
            ->join('units','units.id','=','items.unit_id')
            ->join('orders','orders.id','=','order_items.order_id')
            ->selectRaw("(Select sum(order_items.quantity) from order_items where order_items.deleted_at IS NULL and order_items.item_id = items.id ) as total_quantity")
            ->whereIn('order_items.item_id',$ids)
            ->where('order_items.deleted_at',null)
            ->where('orders.deleted_at',null)
            ->groupBy('order_items.item_id')
            ->get();*/
        $orderTotal = Orders::where('deleted_at',null)->where('order_date',$date)->sum('total');

        return view('Admin.Reports.Invoices.print',['data'=>$invoice,'date'=>$date,'orderTotal'=>$orderTotal]);
    }



    public function Search(Request $request){

        $date = date('y-m-d',strtotime($request->orders_date));

        return redirect()->route('invoices.view.search',$date);
    }
}
