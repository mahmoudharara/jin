<?php


namespace Modules\Admin\Http\Resources;

use App\Locations;
use App\SulalaItem;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class ItemResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        $name = $this->appendTranslatedAttributes($request, 'name');

        $description = $this->appendTranslatedAttributes($request, 'description');
//        $keyword = $this->appendTranslatedAttributes($request, 'keyword');
        $unit = $this->appendTranslatedAttributes($request, 'unit');
        $data = [
            'id' => $this->id,
            'active' => $this->active,
            'image_url' => $this->image?image_url_files($this->image):$this->image_link,
            'barcode' => $this->barcode,
            'quantity' => $this->quantity,
            'limit_store_buy' => $this->limit_store_buy,
            'highest_quantity' => $this->highest_quantity,
            'price' => $this->price,
            'discount_price' => $this->discount_price,
            'keyword' => $this->keyword,
            'brands_id' => $this->brands_id,

        ];
        return array_merge($data, $name, $description, $unit);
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
            'country_id' => $this->country_id,
            'feature_id' => $this->feature_id,
            'brand_id' => $this->brand_id,
            'hint_note' => $this->hint_note,
            'has_note' => $this->has_note,
            'categories' => $this->markets()->select(['id', 'category_id', 'sub_category_id'])->get(),
            'prices' => $this->getPricesLocations(),
        ]);
    }

    /**
     * @param $request
     * @return array
     */
    public function serializeForPreview($request)
    {

        return array_merge($this->toArray($request), [
            'feature_name' => $this->feature->locale_name,
            'brand_name' => $this->brand->locale_name,
            'categories' => MarketResource::collection($this->markets()->get()),
            'prices' => ItemPriceResource::collection($this->prices()->get()),
            'last_week' => [
                'total' => $this->orderItems()->where('created_at', '>', Carbon::today()->subDays(7))->sum('total_price'),
                'count' => $this->orderItems()->where('created_at', '>', Carbon::today()->subDays(7))->count(),
            ],
            'last_month' => [
                'total' => $this->orderItems()->where('created_at', '>', Carbon::today()->subDays(30))->sum('total_price'),
                'count' => $this->orderItems()->where('created_at', '>', Carbon::today()->subDays(30))->count(),
            ],
            'last_year' => [
                'total' => $this->orderItems()->where('created_at', '>', Carbon::today()->subYear(1))->sum('total_price'),
                'count' => $this->orderItems()->where('created_at', '>', Carbon::today()->subYear(1))->count(),
            ],
        ]);
    }
    public function getPricesLocations(){
      $locations= Locations::where(['connect_with_sulala_moll'=>1,'country_id'=>$this->country_id])->get();
        return array_merge(collect($locations->map(function ($item){
            return [
                'location_id'=>$item['id'],
                'id'=>0,
                'discount_price'=>0,
                'price'=>optional(SulalaItem::where('barcode',$this->barcode)->first())->price??0,
            ];
        }))->toArray(),collect($this->prices()->whereNotIn('location_id',collect($locations)->pluck('id')->toArray())->select(['id', 'location_id', 'price', 'discount_price'])->get())->toArray());
    }
}
