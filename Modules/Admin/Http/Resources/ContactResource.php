<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class ContactResource extends BaseResource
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
            'title' => isset($this->title) ? $this->title : trans('lang.untitled'),
            'text' => $this->body,
            'customer_name' => @$this->customer->full_name,
            'customer_mobile' => @$this->customer->mobile,
            'diff_created_at' => diff_timestamp($this->created_at),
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
//return [
//    'id' => $this->id,
//    'name' => $this->name,
//    'role_name' => $this->roles()->first()->name,
//];