<?php


namespace Modules\Admin\Http\Resources;

use App\StoreItemTransactions;
use Modules\Core\Http\Resources\BaseResource;

class WorkTimeResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        $data = [
            'id' => $this->id,
            'work_time_id' => @$this->time_data->id,
            'work_time' => @$this->time_data->time,
            'location_id' => @$this->location_id,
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
