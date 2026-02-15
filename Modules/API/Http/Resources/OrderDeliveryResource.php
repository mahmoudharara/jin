<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use Carbon\Carbon;
use Google\Cloud\Firestore\Admin\V1\Index\IndexField\Order;
use Modules\Core\Http\Resources\BaseResource;

class OrderDeliveryResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'total' => $this->total,
            'total_before' => (double)$this->total_before,
            'total_after' => (double)$this->total_after,
            'discount' => $this->discount ?? 0,
            'delivery_price' => $this->delivery_price ?? 0,
            'delivery_status' => $this->delivery_status,
            'delivery_status_name' => $this->getDeliveryStatusName(),
            'items_images' => $this->itemsMapData('image'),
            'created_at' => diff_for_humans($this->created_at),
            'order_date' => $this->order_date,
            'time_id' => $this->order_time_id,
            'time_text' => @$this->getDayName() . ' ' . trans('api_text.clock') . ' ' . $this->getTime(),
            'address' => @$this->location_data->name,
            'location' => @json_decode($this->data)->location,
            'order_type' => $this->order_type,
            'note' => $this->note,
            'address_id' => $this->location_id,
            'time_name' => $this->getTime() ,
            'delivery_day' => @$this->getDayName(),
            'can_delivery' =>  $this->delivery_id == auth_delivery()->id ? true : false,
            'can_maker' =>  $this->maker_id == auth_delivery()->id ? true : false,
            'customer_data' =>  $this->customer_data ? [
                'first_name' =>$this->customer_data->first_name,
                'last_name' =>$this->customer_data->last_name,
                'mobile' =>$this->customer_data->mobile,
                'country_code' =>$this->customer_data->country_code,
            ] : [],
            'payment_method' => [
                'text' => $this->getPaymentMethodName(),
                'id' => $this->payment
            ],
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

            'items' => OrderItemDeliveryResource::collection($this->items),
            'address_details' =>  new CustomerAddressResource($this->location_data)


        ]);
    }


    public function getTime()
    {

        if ($this->data && json_decode($this->data)->time && json_decode($this->data)->time->time_from) {
            $period = getPeriod(@json_decode($this->data)->time->time_from);
            $time = date('h:i', strtotime(@json_decode($this->data)->time->time_from)). '-' . date('h:i', strtotime(@json_decode($this->data)->time->time_to)) . '-' . $period ;

            return $time;
        } else {
            return '';
        }


    }


}
