<?php

namespace App\Http\Controllers\web;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ItemsReportExport;
use App\Exports\UnitsReportExport;
use App\Exports\OrdersReportExport;
use App\Exports\MultipleInvoice;
use App\Exports\MultipleOrders;
use App\Exports\MultipleOrdersItems;
use App\Exports\OrdersItemsReportExport;
use App\Exports\OrdersExport;
use App\Exports\OrdersExportAddress;
use App\Exports\UItemsExport;
use App\Exports\MultipleExports;
use App\TimeWorking;
use App\Locations;


class ReportsController extends Controller
{
    public function ViewInvoice(){
        $time = TimeWorking::all();
        $areas = Locations::
        where('country_id',auth()->user()->current_country)->get();

        return view('Admin.Reports.invoice',['time'=>$time,'areas'=>$areas]);
    }


    public function ExportInvoiceAddress(Request $request){
        //dd($request->areas);

        if(empty($request->areas)){
            $areas = Locations::where('country_id',auth()->user()->current_country)->pluck('id')->toArray();

            //$areas = null;
        }else{
            $areas = $request->areas;
        }
        if(date('Y-m-d',strtotime($request->orders_date)) != date('Y-m-d',strtotime('01-01-1970'))){
            $date  = date('Y-m-d',strtotime($request->orders_date));
        }else{
            $date = null;
        }


        //dd($areas);
        //dd($areas);

        return Excel::download(new MultipleExports($date,$areas,$request->customerType), 'invoice_address_reports.xlsx');
    }

   /* public function ExportInvoice(Request $request){
        if(date('Y-m-d',strtotime($request->orders_date)) != date('Y-m-d',strtotime('01-01-1970'))){
            $date  = date('Y-m-d',strtotime($request->orders_date));
        }else{
            $date = null;
        }
        if(empty($request->areas)){
            $areas = Locations::where('country_id',auth()->user()->current_country)->pluck('id')->toArray();
        }else{
            $areas = $request->areas;
        }

        //dd($areas);

        return Excel::download(new MultipleInvoice($date,$areas), 'invoice_reports.xlsx');
    }*/
    public function ExportInvoice(Request $request){
        if(date('Y-m-d',strtotime($request->orders_date)) != date('Y-m-d',strtotime('01-01-1970'))){
            $date  = date('Y-m-d',strtotime($request->orders_date));
        }else{
            $date = null;
        }
        if(empty($request->areas) or is_null($request->areas)){
            $areas = Locations::where('country_id',auth()->user()->current_country)->pluck('id')->toArray();
        }else{
            $areas = $request->areas;
        }


        //dd($areas);


        if($request->r_type == 2 || $request->r_type == 3){
            $ids = [];
            foreach (DB::table('items')->select('id')->get('id') as $item){
                $ids[] = $item->id;
            }


            $areas = DB::table('customer_addresses')->whereIn('location_id',$areas)->pluck('id');
//dd($areas);

            $invoice = DB::table('order_items')
                ->select('order_items.*','items.name_ar','items.image as item_image','items.unit_name_ar as u_name','orders.order_date','orders.location_id','orders.delivery_price','orders.deleted_at')
                ->join('items','items.id','=','order_items.item_id')
                ->join('units','units.id','=','items.unit_id')
                ->join('orders','orders.id','=','order_items.order_id')
                ->whereIn('order_items.item_id',$ids)
                ->whereDate('orders.order_date',$date)
                ->where('order_items.deleted_at',null)
                ->where('orders.deleted_at',null)
                ->whereIn('orders.location_id',$areas)
                ->selectRaw("(Select sum(order_items.quantity) from order_items where order_items.deleted_at IS NULL and order_items.item_id = items.id and orders.id = order_items.order_id) as total_quantity")

                ->groupBy('order_items.item_id')
                ->get();

            //dd($invoice);
            $orderTotal= 0.0;
            $DeliveryTotal= 0.0;
            //{{trans("panel.DeliveryPrice")}}
            foreach ($invoice as $item){
                if($item->total_quantity != null){
                    $orderTotal+= ($item->total_price);
                    $DeliveryTotal+= ($item->delivery_price);
                }
            }

            //dd($invoice);
            if($request->r_type == 3){
                // $orderTotal = Orders::where('deleted_at',null)->where('order_date',$date)->sum('total');

                return view('Admin.Reports.Invoices.print',[
                    'data'=>$invoice,
                    'date'=>$date,
                    'orderTotal'=>$orderTotal,
                    'DeliveryTotal'=>$DeliveryTotal,
                ]);

            }else{
                return view('Admin.Reports.Invoices.view',[
                    'data'=>$invoice,
                    'date'=>$date,
                    'areas' => $request->areas,
                    'orderTotal'=>$orderTotal,
                    'DeliveryTotal'=>$DeliveryTotal,
                ]);
            }


        }

        else{
            return Excel::download(new MultipleInvoice($date,$areas), 'invoice_reports.xlsx');

        }

    }

    public function UExportItems(){

        return Excel::download(new UItemsExport, 'items_reports.xlsx');
    }

    public function ExportItems(){

        return Excel::download(new ItemsReportExport, 'items_reports.xlsx');
    }

    public function ExportUnits(){

        return Excel::download(new UnitsReportExport, 'units_reports.xlsx');
    }

    public function ExportOrders(Request $request){

        if(empty($request->areas)){
            //$areas = null;
            $areas = Locations::where('country_id',auth()->user()->current_country)->pluck('id')->toArray();

        }else{
            $areas = $request->areas;
        }

        return Excel::download(new MultipleOrders($request->orders_date,$areas,$request->customerType), 'order_reports_'.Carbon::now().'.xlsx');
    }

    public function ExportOrdersItems(Request $request){
        //Items_data
        if(empty($request->areas)){
            //$areas = null;
            $areas = Locations::where('country_id',auth()->user()->current_country)->pluck('id')->toArray();

        }else{
            $areas = $request->areas;
        }
        return Excel::download(new MultipleOrdersItems($request->items_date,$areas,$request->customerType), 'order_items_reports_'.Carbon::now().'.xlsx');
    }

}
