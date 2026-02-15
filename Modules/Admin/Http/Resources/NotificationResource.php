<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class NotificationResource extends BaseResource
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
            'title' => @$this->data['title_ar'],
            'model_id' => @$this->data['id'],
            'type' => get_resource_name($this->type) ,
            'read_at' => ( string)$this->read_at,
            'diff_created_at' => diff_timestamp($this->created_at),
            'diff_read_at' => diff_timestamp($this->read_at),
            'data' => @$this->data['data']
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
