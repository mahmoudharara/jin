<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class AppResource extends BaseResource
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
            'name' => $this->name,
            'image' => $this->image,
            'image_url' => image_url($this->image),
            'print_image' => $this->image,
            'print_image_url' => image_url($this->print_image),
            'code' => $this->code,
            'active' => (int)$this->active,
        ];
        return array_merge($data, $this->appendTranslatedAttributes($request, 'notification_text'));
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
            'close_data' => json_decode($this->close_data),
            'location_times' => $this->location_times,
        ]);
    }
}
