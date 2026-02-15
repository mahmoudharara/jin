<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class PieceResource extends BaseResource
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
            'type' => (int)$this->type,
            'group_id' => (int)$this->group_id,
            'category_id' => (int)$this->category_id,
            'products_source' =>  $this->products_source,
            'is_active' => (int)$this->is_active,
//            'image1' => $this->image1,
//            'image1_url' => image_url($this->image1),
//            'image2' => $this->image2,
//            'image2_url' => image_url($this->image2),
//            'image3' => $this->image3,
            'text_color' => $this->text_color,
            'background_color' => $this->background_color,
            'image3_url' => image_url($this->image3),
            'locations' => json_decode($this->locations)

        ];
        return array_merge($data,
            $this->appendTranslatedAttributes($request, 'title'),
            $this->appendTranslatedAttributes($request, 'description'),
            $this->appendTranslatedAttributes($request, 'banner')
        );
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
            'items' => PieceItemResource::collection($this->items()->orderBy('position')->get())
        ]);
    }
}
