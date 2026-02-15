<?php


namespace Modules\Admin\Http\Resources;

use App\ItemsPrice;
use App\StoreItem;
use Carbon\Carbon;
use Modules\Core\Http\Resources\BaseResource;

class ItemTestResource extends BaseResource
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

        $ItemsPrice = ItemsPrice::where('item_id', $this->id)->where('location_id', 58)->first();
        $price_58 =null;
        $discount_price_58 =null;
        if ($ItemsPrice) {
            $price_58 = $ItemsPrice['price'];
            $discount_price_58 = $ItemsPrice['discount_price'];
        }
        $storeItem = StoreItem::where('item_id',  $this->id )->where('location_id',58)->first();
        $data = [
            'id' => $this->id,
            'active' => $this->active,
            'image_url' => image_url_files($this->image),
            'barcode' => $this->barcode,
            'quantity' => $this->quantity,
            'limit_store_buy' => $this->limit_store_buy,
            'highest_quantity' => $this->highest_quantity,
            'price' => $this->price,
            'discount_price' => $this->discount_price,
            'keyword' => $this->keyword,
            'brands_id' => $this->brands_id,
            'price_58' => $price_58,
            'discount_price_58' => $discount_price_58,
            'store' => $storeItem ?$storeItem->amount  : '',
//            'categories' => MarketResource::collection($this->markets()->get()),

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
            'categories' => $this->markets()->select(['id', 'category_id', 'sub_category_id'])->get(),
            'prices' => $this->prices()->select(['id', 'location_id', 'price', 'discount_price'])->get(),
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
}
