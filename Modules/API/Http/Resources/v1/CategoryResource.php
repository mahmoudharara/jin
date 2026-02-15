<?php


namespace Modules\API\Http\Resources\v1;

use App\Locations;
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
      $location=  Locations::find($request->get('location_id'));
        $request->request->add(['error_coefficient'=>optional($location)->error_coefficient]);
        $data = [
            'id' => $this->id,
            'locale_name' => $this->getAttributeByLocale($this->name),
            'active' => $this->active,
            'image_small_url' => image_url_files($this->image_small),
            'image_large_url' => image_url_files($this->image_large),

        ];

        return array_merge($data);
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
      'children' =>   (SubCategoryResource::collection($this->Sub_category_data))->toArray($request)
        ]);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForErp($request)
    {


        $barcodes = isset($this->items)?  $this->items->where('barcode', '!=', null)->pluck('barcode')->toArray() : [];
        $body['Branch_ID'] = $request->branch_id_arp;
        $body['Barcodes'] = $barcodes;
        $request['erp_items'] =  count($barcodes) ? base_erp_send('ItemsFromBody', 'post', $body) : [];
        $request['erp_barcodes'] = collect($request['erp_items'])->pluck('Barcode')->toArray();

        return array_merge($this->toArray($request), [
            'children' =>   (SubCategoryResource::collection($this->Sub_category_data()->has('items')->where('active', 1)->get()))->toArray($request)

        ]);
    }


}
