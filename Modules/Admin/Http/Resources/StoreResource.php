<?php


namespace Modules\Admin\Http\Resources;

use App\StoreItemTransactions;
use Modules\Core\Http\Resources\BaseResource;

class StoreResource extends BaseResource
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
//
        $data = [
            'id' => $this->id,
            'count_items' => $this->storeItems()->count(),
            'store_type' => $this->parent_id == 0 ? trans('panel.main_store') : trans('panel.secondary_store')   ,
            'parent' => $this->parent ? (new LocationResource($this->parent))->loca_name ?? '' : '',
        ];
//
//
//        $data = parent::toArray($request);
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
