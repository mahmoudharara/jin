<?php


namespace Modules\Admin\Http\Resources;

use App\AppsModel;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class MarketItemResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return ItemResource
     */
    public function toArray($request)
    {

//dd($this);
        return new ItemResource($this->item);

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
