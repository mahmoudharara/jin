<?php


namespace Modules\Admin\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class CategoryResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $translated = $this->appendTranslatedAttributes($request, 'name');
        $data = [
            'id' => $this->id,
            'image_small' => $this->image_small,
            'image_large' => $this->image_large,
            'active' => $this->active,
            'image_small_url' => image_url_files($this->image_small),
            'image_large_url' => image_url_files($this->image_large)
        ];
        if ($request->has('no_pagination'))
            $data['children'] = SubCategoryResource::collection($this->Sub_category_data);
        return array_merge($data, $translated);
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
