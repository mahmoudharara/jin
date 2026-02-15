<?php

namespace App\Exports;
use App\CustomerAddresses;
use App\Orders;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class OrdersExport implements FromView , WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $date,$areas;
    public function __construct($date,$areas)
    {
        $this->date = $date;
        $this->areas = $areas;
    }

    public function view(): View
    {


        $ids = [];
        foreach (DB::table('items')->select('id')->get('id') as $item){
            $ids[] = $item->id;
        }

        if(is_null($this->date)){
            if(is_null($this->areas)){
                $invoice = DB::table('order_items')->select('order_items.*','items.name_ar','items.unit_name_ar as u_name','orders.order_date')->
                join('items','items.id','=','order_items.item_id')
                    ->join('units','units.id','=','items.unit_id')
                    ->join('orders','orders.id','=','order_items.order_id')
                    ->selectRaw("(Select sum(order_items.quantity) from order_items where order_items.deleted_at IS NULL and order_items.item_id = items.id ) as total_quantity")
                    ->whereIn('order_items.item_id',$ids)
                    ->where('order_items.deleted_at',null)
                    ->where('orders.deleted_at',null)
                    ->groupBy('order_items.item_id')
                    ->get();

                /*DB::table('items')->join('units','units.id','=','items.unit_id')
                ->select('items.*','units.name_ar as u_name')->selectRaw("(select sum(order_items.quantity) from order_items where order_items.item_id = items.id) as total_quantity")
                ->get();*/

                $orderTotal = Orders::where('deleted_at',null)->sum('total');
            }else{
              $areas = DB::table('customer_addresses')->whereIn('location_id',$this->areas)->pluck('id');


              $invoice = DB::table('order_items')->select('order_items.*','items.name_ar','items.unit_name_ar as u_name','orders.order_date')->
                join('items','items.id','=','order_items.item_id')
                    ->join('units','units.id','=','items.unit_id')
                    ->join('orders','orders.id','=','order_items.order_id')
                    ->selectRaw("(Select sum(order_items.quantity) from order_items where order_items.deleted_at IS NULL and order_items.item_id = items.id ) as total_quantity")
                    ->whereIn('order_items.item_id',$ids)
                    ->where('order_items.deleted_at',null)
                    ->where('orders.deleted_at',null)
                    ->where('orders.location_id',$areas)
                    ->groupBy('order_items.item_id')
                    ->get();

                /*DB::table('items')->join('units','units.id','=','items.unit_id')
                ->select('items.*','units.name_ar as u_name')->selectRaw("(select sum(order_items.quantity) from order_items where order_items.item_id = items.id) as total_quantity")
                ->get();*/

                $orderTotal = Orders::where('deleted_at',null)->where('order_date',$this->date)->where('location_id',$this->areas)->sum('total');
            }

        }else{
            // TODO: Implement view() method.
            if(is_null($this->areas)){
                $invoice = DB::table('order_items')->select('order_items.*','items.name_ar','items.image','items.unit_name_ar as u_name','orders.order_date')->
                join('items','items.id','=','order_items.item_id')
                    ->join('units','units.id','=','items.unit_id')
                    ->join('orders','orders.id','=','order_items.order_id')
                    ->whereIn('order_items.item_id',$ids)
                    ->whereDate('orders.order_date',$this->date)
                    ->where('order_items.deleted_at',null)
                    ->where('orders.deleted_at',null)
                    ->selectRaw("(Select sum(order_items.quantity) from order_items where orders.deleted_at IS NULL and order_items.item_id = items.id and orders.id = order_items.order_id) as total_quantity")

                    ->groupBy('order_items.item_id')
                    ->get();

                $orderTotal = Orders::where('deleted_at',null)->where('order_date',$this->date)->sum('total');

            }else{

                $areas = CustomerAddresses::where('location_id',$this->areas)->pluck('id');

                $invoice = DB::table('order_items')->select('order_items.*','items.name_ar','items.image as item_image','items.unit_name_ar as u_name','orders.order_date')->
                join('items','items.id','=','order_items.item_id')
                    ->join('units','units.id','=','items.unit_id')
                    ->join('orders','orders.id','=','order_items.order_id')
                    ->whereIn('order_items.item_id',$ids)
                    ->whereDate('orders.order_date',$this->date)
                    ->where('order_items.deleted_at',null)
                    ->where('orders.deleted_at',null)
                    ->whereIn('orders.location_id',$areas)
                    ->selectRaw("(Select sum(order_items.quantity) from order_items where orders.deleted_at IS NULL and order_items.item_id = items.id and orders.id = order_items.order_id) as total_quantity")

                    ->groupBy('order_items.item_id')
                    ->get();
                //dd($invoice);


//                $invoice = DB::table('order_items')->select('order_items.*','items.name_ar','items.image','items.unit_name_ar as u_name','orders.order_date')->
//                join('items','items.id','=','order_items.item_id')
//                    ->join('units','units.id','=','items.unit_id')
//                    ->join('orders','orders.id','=','order_items.order_id')
//                    ->whereIn('order_items.item_id',$ids)
//                    ->whereDate('orders.order_date',$this->date)
//                    ->where('order_items.deleted_at',null)
//                    ->where('orders.deleted_at',null)
//                    ->where('orders.location_id',$this->areas)
//                    ->selectRaw("(Select sum(order_items.quantity) from order_items where orders.deleted_at IS NULL and order_items.item_id = items.id and orders.id = order_items.order_id) as total_quantity")
//
//                    ->groupBy('order_items.item_id')
//                    ->get();
                $orderTotal = Orders::where('deleted_at',null)->where('order_date',$this->date)->where('location_id',$this->areas)->sum('total');
                //dd($invoice);
            }


                /*DB::table('items')->join('units','units.id','=','items.unit_id')
                ->select('items.*','units.name_ar as u_name')->selectRaw("(select sum(order_items.quantity) from order_items where order_items.item_id = items.id and order_items.order_id in(select id from orders where order_date = '$this->date') ) as total_quantity")
                ->get();*/

        }



        return view('Admin.Reports.Exports.invoice', [
            'invoice' => $invoice,

            'orderTotal' => $orderTotal,
            'date' => is_null($this->date) ? '' : $this->date
        ]);
    }

    public function title(): string
    {
        try{
            return 'Area ('.$this->areas.')';

        }catch (\Exception $e){
            return 'invoice_address';
        }

    }
}
