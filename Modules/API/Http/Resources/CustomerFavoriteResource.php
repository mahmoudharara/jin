<?php

namespace Modules\API\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerFavoriteResource extends JsonResource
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
     * @return ItemResource
     */
    public function serializeForEdit($request)
    {
        return $this->toArray($request) ;
    }

    public function serializeForFind($request)
    {
        return $this->toArray($request) ;
    }
}
