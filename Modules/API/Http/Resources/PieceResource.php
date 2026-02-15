<?php

namespace Modules\API\Http\Resources;

use App\Brands;
use App\Category;
use App\Customer;
use App\CustomerFavorite;
use App\Locations;
use App\Market;
use App\Piece;
use Modules\API\Repositories\BrandRepository;
use Modules\API\Repositories\CategoryRepository;
use Modules\API\Repositories\ItemRepository;
use Modules\Core\Http\Resources\BaseResource;

class PieceResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $location=  Locations::find($request->header('location_id'));
        $request->request->add(['error_coefficient'=>optional($location)->error_coefficient,
            'connect_with_sulala_moll'=>(bool)optional($location)->connect_with_sulala_moll,
        ]);
        $data = [
            'id' => $this->id,
            'title' => (string)$this->locale_title,
            'description' => (string)$this->locale_description,
            'type' => (int)$this->type,
            'products_source' => $this->products_source,
            $this->mergeWhen($this->type == Piece::TEXT_BANNER, [
                'background_color' => (string)$this->background_color,
                'text_color' => (string)$this->text_color,
                'banner' => (string)$this->locale_banner,
            ]),
            $this->mergeWhen(($this->type == Piece::ITEMS && $this->products_source == 'groups'), [
                'group_id' => $this->group_id,
            ]),
            $this->mergeWhen(($this->type == Piece::ITEMS && $this->products_source == 'categories'), [
                'category_id' => $this->category_id,
            ]),
            'items' => $this->getItems($request) ?? [],


//            $this->mergeWhen($this->getItems()->count() > 0, [
//
//            ])
        ];

        return $data;
    }

    public function getItems($request)
    {
        $repoCategoryInstance = new CategoryRepository();
        $repoBrandsInstance = new BrandRepository();
        $repoItemsInstance = new ItemRepository();

        switch ((int)$this->type) {
            case Piece::CATEGORIES :
                return CategoryResource::collection($repoCategoryInstance->getQuery()->orderBy($repoCategoryInstance->__orderBy(), $repoCategoryInstance->__sortBy())->get());
            case Piece::BRANDS :
                return BrandResource::collection($repoBrandsInstance->getQuery()->get());
            case  Piece::FAVORITE :
//                return isset($this->favorites) && $this->favorites ? CustomerFavoriteResource::collection($this->favorites) : collect([]);
                if (auth_customer())
                    $customer = Customer::find(auth_customer()->id);

                return isset($customer) && $customer->customerFavorite ? CustomerFavoriteResource::collection($customer->customerFavorite) : collect([]);

            case  Piece::TEXT_BANNER :
                return collect([]);

            case  Piece::ITEMS :

                if ($this->products_source == 'categories' && $this->category_id) {
                    $items = Market::where('category_id', $this->category_id)->take(5)->pluck('item_id')->toArray();
                    return collect((ItemResource::collection($repoItemsInstance->getQuery()->whereIn('id', $items)->get()))->toArray($request))->filter(function ($item) {
                        return $item['amount'] > 0 && $item['price'] > 0;
                    })->values();
                }


                if ($this->products_source == 'groups' && $this->group_id)
                    return $this->group && $this->group->items ? collect((ItemResource::collection($this->group->items->take(5))->toArray($request)))->filter(function ($item) {
                        return $item['amount'] > 0 && $item['price'] > 0;
                    })->values() : collect([]);

                return collect([]);
            default :
                return PieceItemResource::collection($this->items()->active()->get());
        }

    }
}
