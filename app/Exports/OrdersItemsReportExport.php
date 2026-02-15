<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\OrderItems;
use Maatwebsite\Excel\Concerns\WithTitle;

class OrdersItemsReportExport implements FromView , WithTitle
{
    private $date,$areas,$customerType;
    public function __construct($date,$areas,$customerType)
    {
        $this->date = $date;
        $this->areas = $areas;
        $this->customerType  = $customerType;
    }

    public function view(): View
    {
        if(empty($this->date)){
            $this->date = "";
            if(is_null($this->areas)){
                $orders =  OrderItems::query();
            }else{
                $orders =  OrderItems::join('orders','orders.id','=','order_items.order_id')
                    ->where('orders.location_id',$this->areas)
                   ;
            }

        }else{
            if(is_null($this->areas)){
                $orders =  OrderItems::where('deleted_at',null)->where('order_date',date('Y-m-d',strtotime($this->date)));
            }else{
                $orders =  OrderItems::join('orders','orders.id','=','order_items.order_id')
                    ->where('order_items.deleted_at',null)
                        ->where('order_items.order_date',date('Y-m-d',strtotime($this->date)))
                    ->where('orders.location_id',$this->areas)
                  ;
            }
        }

        if($this->customerType == 0){
            $orders = $orders->with('Items')->get();
        }elseif($this->customerType == 1){
            $orders =  $orders->with('Items')->whereHas('order.customer_data', function ($query) {
                $query->where('lang',1);
            })->get();
        }else{
            $orders = $orders->with('Items')->whereHas('order.customer_data', function ($query) {
                $query->where('lang','!=',1);
            })->get();
        }
  

        return view('Admin.Reports.Exports.order_items', [
            'orders' => $orders,
            'date' => empty($this->date) ? '' :date('Y-m-d',strtotime($this->date))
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
