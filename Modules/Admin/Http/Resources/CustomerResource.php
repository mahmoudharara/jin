<?php


namespace Modules\Admin\Http\Resources;

use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class CustomerResource extends BaseResource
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
            'name' => $this->first_name . ' ' . $this->last_name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'mobile' => $this->mobile,
            'version_name' => $this->version_name,
            'region' => $this->region,
            'status' => $this->status,
            'model' => $this->model,
            'notes' => $this->notes,
            'type' => $this->type,
            'diff_created_at' => Carbon::parse($this->created_at)->diffForHumans(),
            'device_type' => $this->type == 1 ? 'Android' : 'IOS',
            'order_count' => $this->orders->count(),
            'order_sum' => $this->orders->sum('total'),
            'addresses' => AddressResource::collection($this->address_data) ,
            'orders' => OrderResource::collection($this->orders),



//             'verify_code',
//            'editable_code',
//            'new_mobile',
//            'status', 'type', 'country_id', 'version_name', 'access_token', 'device_token', 'active', 'lang', 'model', 'version', 'is_show', 'notes'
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
        return $this->toArray($request);
    }
}
