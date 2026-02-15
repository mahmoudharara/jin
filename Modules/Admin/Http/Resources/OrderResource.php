<?php


namespace Modules\Admin\Http\Resources;

use App\DeliveryTeam;
use Carbon\Carbon;
use Modules\Admin\Entities\PreviousOrder;
use Modules\Core\Http\Resources\BaseResource;

class OrderResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        $time = @json_decode($this->data)->time;


        $data = [
            'id' => $this->id,
            'customer_name' => @$this->customer_details->first_name . ' ' . @$this->customer_details->last_name,
            'customer_mobile' => $this->customer_details->mobile,
            'order_date' => $this->order_date,
            'order_time' =>$this->delivery_time_type != 'on_time'? format_time(@$time->time_from) . " - " . format_time(@$time->time_to):get_date_and_time_format($this->estimated_delivery_time),
            'total_before' => $this->total_before,
            'total' => $this->total_after,
            'note' => $this->note,
            'delivery_id' => $this->delivery_id,
            'location_id' => $this->location_id,
            'maker_id' => $this->maker_id,
            'total_after' => $this->total_after,
            'delivery_address' => @json_decode($this->data)->location->name ??'',
            'latitude' => @json_decode($this->data)->location->latitude,
            'longitude' => @json_decode($this->data)->location->longitude ,
            'delivery_status' => $this->delivery_status,
            'discount' => $this->discount,
            'promo' => $this->promo ? $this->promo->codetext : null,
            'location' => $this->location_data ? new LocationResource($this->location_data->location) : '',
            'payment' => $this->payment == 1 ? trans('panel.cash') : trans('panel.creditCard'),

        ];
        if (!($this->resource instanceof PreviousOrder) && auth_user()) {
            $data['deliveries'] = DeliveryTeam::where('country_id', auth_user()->current_country)->whereIn('type', [1, 2])->select('id', 'full_name', 'type')->get();
            $data['makers'] = DeliveryTeam::where('country_id', auth_user()->current_country)->whereIn('type', [1, 3])->select('id', 'full_name', 'type')->get();
        }
//        dd($data);
        return $data;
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
            'position' => [
                'lat' => @json_decode($this->data)->location->latitude,
                'lng' => @json_decode($this->data)->location->longitude ,
            ],
            'delivery_price' => $this->delivery_price,
            'order_time_id' => $this->order_time_id,
            'items' => OrderItemResource::collection($this->items),
            'addresses' => (array)@collect(@$this->customer_data->address_data)->toArray(),
//            'times' => TimeWorkingDaily::where('country_id', auth_user()->current_country)->get(),
            'times' => [],
        ]);
    }
}
