<?php

namespace App\Http\Controllers\API;

use App\Category;
use App\SubCategory;
use App\Customer;
use App\Items;
use App\Country;
use App\Locations;
use App\Orders;
use App\AppsModel;
use App\CustomerAddresses;
use App\Http\Resources\ItemCollection;
use App\Http\Resources\ItemResource;
use App\Order;
use App\Market;
use App\StoreItemTransactions;
use App\Repositories\Category\ICategoryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class ItemsController extends APIController
{
    //
    private $error_code = 400;

    public function __construct()
    {
//        $this->middleware('API', ['only' => []]);
    }

    public function index(Request $request, $category_id)
    {
        $language = $request->header('Accept-Language');
        $appCode = $request->header('App-Code');
        $country = Country::where('id', $request->country_id)->first();
        $customerAddresses = null;
        $sub_category_id = $request->sub_category_id;
        $id = 1;
        if ($country['p_lang'] != $language) {
            $id = 2;
        }
        $customerAddresses = CustomerAddresses::find($request->location_id);
        try {

            $items = Market::
            with('itemMarket')->whereHas('itemMarket', function ($query) use ($request,$sub_category_id, $category_id ,$id ,$customerAddresses) {
                $query->where('active', 1)->whereIn('items.lang', [$id, 0])->where('country_id',$request->country_id);
            });

            if (isset($request->location_id) && $request->location_id != 0) {
                $locationsDatas = Locations::where('id',$customerAddresses->location_id)->first();
                $location_id = $locationsDatas->id;
                if($locationsDatas->parent_id != 0){
                    $location_id = $locationsDatas->parent_id;
                }

                //return $this->successResponse('Fetched Successfully', [$customerAddresses->location_id,$location_id]);

                /*$imports = StoreItemTransactions::where('item_id', 866)->whereHas('transactions', function ($query) use ($location_id) {
                    $query->where('type', 2);
                })->where('location_id', 5)->sum('amount');
                $exports = StoreItemTransactions::where('item_id', 866)->whereHas('transactions', function ($query) use ($location_id) {
                    $query->where('type', 1);
                })->where('location_id', 5)->sum('amount');
                $remind = $imports - $exports;

                return $this->successResponse('Fetched Successfully', [$imports , $exports, $remind]);*/

                //$location_id = $customerAddresses->location_id;

                $itemsId =   StoreItemTransactions::where('location_id',(int)$location_id )->pluck('item_id')->toArray();


                $items = $items->whereIn('item_id',$itemsId) ;
            }


            if ($sub_category_id) {
                $items = $items->where('sub_category_id', $sub_category_id);
            }

            $items = $items->where('category_id', $category_id)->OrderBy('ordered', 'asc')->paginate(16);

          
            $pagination = $items;
            $request['customerAddresses'] = $customerAddresses;

            $items = new ItemCollection($items);

            $pagination = $pagination->toArray();
            unset($pagination['data']);
            $dataPaging['Items'] = $items;
            $dataPaging['pagination'] = $pagination;


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $dataPaging);
    }

    public function search(Request $request)
    {
        $key = $request->key;
        $language = $request->header('Accept-Language');
//        $appCode = $request->header('App-Code');
        $customerAddresses = CustomerAddresses::find($request->location_id);
        $country = Country::where('id', $request->country_id)->first();
        $id = 1;
        if ($country['p_lang'] != $language) {
            $id = 2;
        }
        try {
            $items = Market::
            with('itemMarket')->whereHas('itemMarket', function ($query) use ($request ,$id ,$customerAddresses,$key) {
                $query->search($key)->where('active', 1)->whereIn('items.lang', [$id, 0])
                    ->where('country_id',$request->country_id);
            });
            if (isset($request->location_id) && $request->location_id != 0) {
                $locationsDatas = Locations::where('id',$customerAddresses->location_id)->first();
                $location_id = $locationsDatas->id;
                if($locationsDatas->parent_id != 0){
                    $location_id = $locationsDatas->parent_id;
                }
                //$location_id = $customerAddresses->location_id;
                $itemsId =   StoreItemTransactions::where('location_id',(int)$location_id )->pluck('item_id')->toArray();


                $items = $items->whereIn('item_id',$itemsId) ;
            }


            $items = $items->OrderBy('ordered', 'asc')->paginate(8);

            $pagination = $items;
            $request['customerAddresses'] = $customerAddresses;
            $data = new ItemCollection($items);
            $pagination = $pagination->toArray();
            unset($pagination['data']);
            $dataPaging['Items'] = $data;
            $dataPaging['pagination'] = $pagination;

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $dataPaging);
    }

    public function getSpacific($id)
    {

        $data = Items::where('id', $id)->first();
        $data = new ItemResource($data);
        if ($data) {
            return $this->successResponse('Fetched Successfully', $data);
        } else {
            return $this->failedResponse('Fetched Error');
        }


    }


}
