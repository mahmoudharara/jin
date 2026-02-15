<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use Carbon\Carbon;
use Google\Cloud\Firestore\Admin\V1\Index\IndexField\Order;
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
//dd(request()->header('timezone'));

        return [
            'id' => $this->id,
            'total' => $this->total,
            'total_before' => (double)$this->total_before,
            'total_after' => (double)$this->total_after,
            'discount' =>  $this->discount ? number_format($this->discount, 2) :  0,
            'delivery_price' => $this->delivery_price ?? 0,
            'delivery_status' => $this->delivery_status,
            'delivery_status_name' => $this->getDeliveryStatusName(),
            'items_images' => $this->itemsMapData('image'),
            'created_at' => diff_for_humans($this->created_at),
            'order_date' => $this->order_date,
            'time_id' => $this->order_time_id,
            'time_text' => @$this->getDayName() . ' ' . trans('api_text.clock') . ' ' . $this->getTime(),
            'address' => @$this->location_data->name,
            'location_id' => @json_decode($this->data)->location->location_id,
            'order_type' => $this->order_type,
            'note' => $this->note,
            'estimated_delivery_time' => $this->estimated_delivery_time,
            'delivery_time_type' => $this->delivery_time_type,
            'address_id' => $this->location_id,
            'time_name' => $this->getTime(),
            'delivery_day' => @$this->getDayName(),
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
        if (isset($request->is_edit) && (boolean)$request->is_edit)
            $request['location_id'] = @json_decode($this->data)->location->location_id;

        return array_merge($this->toArray($request), [

            'items' => OrderItemResource::collection($this->items),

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
