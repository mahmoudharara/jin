<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use App\ItemsPrice;
use App\CustomerAddresses;
use App\StoreItemTransactions;

class CountryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {


        return [
            'id' => $this['id'],
            'name' => $this['name'],
            'image' => $this['image'],
            'details' => $this['details'],
        ];
    }
}
