<?php


namespace Modules\Admin\Http\Resources;

use App\Customer;
use App\StoreItemTransactions;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class ChatResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $customer ='';
        if(isset($this['userId']))
        $customer = Customer::find($this['userId']);

        $data = [
            'id' => $customer ?$customer->id : '',
            'created_at' => isset($this['created_at'])? $this['created_at'] : '',
            'updatedAt' => isset($this['updatedAt'])? Carbon::parse($this['updatedAt'])->toDateString(): '',
            'customer_name' => $customer ? $customer->first_name . '' . $customer->last_name : '',
            'customer_mobile' => $customer ? $customer->mobile : '',


        ];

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

        ]);
    }
}
