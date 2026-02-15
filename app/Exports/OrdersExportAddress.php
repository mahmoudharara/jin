<?php

namespace App\Exports;
use App\Orders;
use App\TimeWorking;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class OrdersExportAddress implements FromView , WithTitle
{
    /**
     * @return \Illuminate\Support\Collection
     */
    /*private $date,$time;
    public function __construct($date,$time)
    {
        $this->date = $date;
        $this->time = $time;


    }

    public function view(): View
    {

        if(!is_null($this->date) and is_null($this->time)){
            $invoice = Orders::with('customer_data')->where('deleted_at',null)->where('order_date',date('Y-m-d',strtotime($this->date)))->get();
        }elseif(!is_null($this->time) and is_null($this->date)){
            $invoice = Orders::with('customer_data')->where('deleted_at',null)->where('order_time_id',$this->time)->get();
        }elseif(is_null($this->date) and is_null($this->time)){
            $invoice = Orders::with('customer_data')->where('deleted_at',null)->get();
        }else{
            $invoice = Orders::with('customer_data')->where('deleted_at',null)->where('order_date',date('Y-m-d',strtotime($this->date)))->where('order_time_id',$this->time)->get();
        }

        try{
            $t = TimeWorking::where('id',$this->time)->first();
            $times = date('H:i',strtotime($t->time_from)) .'-'.date('H:i',strtotime($t->time_to));

        }catch (\Exception $e){
            $times = "";
        }



       return view('Admin.Reports.Exports.invoice_address', [
            'invoice' => $invoice,
            'times' => $times,
            'date' => is_null($this->date) ? '' :date('Y-m-d',strtotime($this->date))
        ]);
    }

    public function title(): string
    {
        try{
            return 'Times ('.$this->time.')';

        }catch (\Exception $e){
            return 'invoice_address';
        }

    }*/


    private $date,$areas,$customerType;
    public function __construct($date,$areas,$customerType)
    {
        $this->date = $date;
        $this->areas = $areas;
        $this->customerType = $customerType;
    }

    public function view(): View
    {



        if(empty($this->areas)){
            $areas = Locations::where('country_id',auth()->user()->current_country)->pluck('id')->toArray();
        }else{
            $areas = [$this->areas];
        }


        $areas = DB::table('customer_addresses')->whereIn('location_id',$areas)->pluck('id');



        if(empty($this->date)){
            if(is_null($this->areas)){
                $data = Orders::with(['customer_data', 'location_data.location', 'time_data', 'Items_data', 'time_data_daily']);

            }else{

                $data = Orders::whereHas('location_data', function ($query) use ($areas) {
                    $query->whereIn('location_id', $areas);
                })->with(['customer_data', 'location_data.location', 'time_data', 'Items_data', 'time_data_daily']);

            }

        }else{
            if(is_null($this->areas)){
                $data = Orders::whereDate('order_date', Carbon::parse($this->date))->with(['customer_data', 'location_data.location', 'time_data', 'Items_data', 'time_data_daily']);
            }else{
                $data = Orders::whereHas('location_data', function ($query) use ($areas) {
                    $query->whereIn('location_id', $areas);
                })->whereDate('order_date', Carbon::parse($this->date))->with(['customer_data', 'location_data.location', 'time_data', 'Items_data', 'time_data_daily']);

            }

        }

        if($this->customerType == 0){
            $orders = $data->whereHas('customer_data', function ($query) {
                $query->where('country_id', auth()->user()->current_country);
            })->get();
        }elseif($this->customerType == 1){
            $orders =  $data->whereHas('customer_data', function ($query) {
                $query->where('lang',1)->where('country_id', auth()->user()->current_country);
            })->get();
        }else{
            $orders = $data->whereHas('customer_data', function ($query) {
                $query->where('lang','!=',1)->where('country_id', auth()->user()->current_country);
            })->get();
        }

        //dd($data);

        return view('Admin.Reports.Exports.invoice_address', [
            'invoice' => $orders,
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
