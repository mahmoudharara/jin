<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class MarketResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return ItemResource
     */
    public function toArray($request)
    {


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
