<?php


namespace Modules\Admin\Http\Resources;

use App\StoreItemTransactions;
use Modules\Core\Http\Resources\BaseResource;

class TransactionsResource extends BaseResource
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
        ];
        return array_merge($data, $translated );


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
