<?php


namespace Modules\API\Http\Resources;

use App\AppsModel;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class MarketCategoryResource extends BaseResource
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return array|CategoryResource
     */
    public function toArray($request)
    {


        return new CategoryResource($this->category);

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
