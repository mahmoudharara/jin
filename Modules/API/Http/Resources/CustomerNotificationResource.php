<?php


namespace Modules\API\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class CustomerNotificationResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = json_decode($this->data,true);

        return [
            'id' => $this->id,
            'title' => $this->title ,

            'date' => date('m/d', strtotime($this->created_at)),
            'status' => $this->seen_at ? true : false,
            'url' => $this->url,
            'type' => (int)$this->getValueByKey($this->steering_type),
            'category_id' =>$this->category_id ?? 0,
            'item_id' => $this->item_id ?? 0,
            'position' => $this->position  ?? 0,
            'image' => $this->image,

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

        ]);
    }
    public function data()
    {
        return [
            '6' => 'category',
            '5' => 'item',
            '4' => 'link'
        ];
    }

    public function getValueByKey($type)
    {
        foreach ($this->data() as $key => $value) {
            if ($value == $type)
                return $key;


        }


    }

}
