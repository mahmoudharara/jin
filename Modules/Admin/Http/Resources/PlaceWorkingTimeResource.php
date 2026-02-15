<?php

namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class PlaceWorkingTimeResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        if (isset($this->time_data))
            return (new self($this->time_data))->toArray($request);

        return [
            'id' => $this->id,
            'work_time_id' => $this->id,
            'time_from' => @date('h:i A', strtotime($this->time_from)),
            'time_to' => @date('h:i A', strtotime($this->time_to)),
            'time' => $this->time,
//            'type' => @$this->time_data->type,
//            'time_from' => @$this->time_data->time_from,
//            'time_to' => @$this->time_data->time_to,
//            'active' => @$this->time_data->active,
            'type' => @$this->type,
            'active' => @$this->active,
        ];
    }
}
