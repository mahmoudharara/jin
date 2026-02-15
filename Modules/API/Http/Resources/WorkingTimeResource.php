<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use App\Orders;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class WorkingTimeResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
         $app = AppsModel::where('code',$request->header('App-Code'))->first();
         $work_time = $this->time_data ? date('h:i', strtotime($this->time_data->time_to)) . "-" . date('h:i', strtotime($this->time_data->time_from)) : '';
         $period = $this->time_data ?  getPeriod($this->time_data->time_from) : '';


         if ($app && $app->location_times == 1 ){
             $work_time = $this->time_data->time;
             $period = '';
         }

        $order_count = $this->orders_tomorrow->count();

         if (isset($request->type) &&  $request->type == Orders::ORDER_TODAY )
             $order_count = $this->orders_today->count();



         return [
            'id' =>  $this->time_data->id,
//            'id' =>  $this->work_time_id,
            'work_time' =>$work_time ,
            'period' => $period,
            'is_full' => $this->orders_number <= $order_count  , //true is full
            'status' => isset($request->type) &&  $request->type == Orders::ORDER_TODAY  ? date('H:i', strtotime($this->time_data->time_from)) > Carbon::now()->addMinutes(15)->format('H:i')  ? true :false : true,
        ];
    }
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return array_merge($this->toArray($request), [

        ]);
    }
}
