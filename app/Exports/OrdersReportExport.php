<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Orders;
use Maatwebsite\Excel\Concerns\WithTitle;

class OrdersReportExport implements FromView , WithTitle
{
    private $date,$areas,$customerType;
    public function __construct($date,$areas,$customerType)
    {
        $this->date = $date;
        $this->areas = $areas;
        $this->customerType = $customerType;
    }

    public function view(): View
   {
       if(empty($this->date)){
           if(is_null($this->areas)){
               $orders =  Orders::with(['customer_data']);

           }else{
               $orders =  Orders::with(['customer_data'])
                   ->where('location_id',$this->areas)
                 ;
           }

       }else{
           if(is_null($this->areas)){
               $orders =  Orders::with(['customer_data'])
                   ->where('order_date',date('Y-m-d',strtotime($this->date)));
           }else{
               $orders =  Orders::with(['customer_data'])
                   ->where('order_date',date('Y-m-d',strtotime($this->date)))
                   ->where('location_id',$this->areas)
                  ;
           }

       }
       if($this->customerType == 0){
           $orders = $orders->get();
       }elseif($this->customerType == 1){
           $orders =  $orders->whereHas('customer_data', function ($query) {
               $query->where('lang',1);
           })->get();
       }else{
           $orders = $orders->whereHas('customer_data', function ($query) {
               $query->where('lang','!=',1);
           })->get();
       }

       return view('Admin.Reports.Exports.orders', [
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
