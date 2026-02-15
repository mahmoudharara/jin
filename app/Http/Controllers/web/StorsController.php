<?php

namespace App\Http\Controllers\web;

use App\Repositories\Sliders\ISlidersRepository;
use App\Http\Resources\ItemResource;
use App\Http\Resources\ItemCollection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use App\SlidersOffer;
use App\Category;
use Illuminate\Support\Facades\Input;
use App\Locations;
use App\Items;
use App\transactions;
use App\StoreItemTransactions;
use App\Http\Resources\StoreItemCollection;
use App\Http\Resources\StoreItemResource;
use PDF;
use function GuzzleHttp\Promise\all;

class StorsController extends Controller
{


    public function index()
    {

        $data = Locations::where('country_id',auth()->user()->current_country)->OrderBy('id', 'desc');
        if (Auth::user()->locations == 1) {
            $data = $data->where('country_id',auth()->user()->current_country)->get();
        } else {
            if (count(json_decode(Auth::user()->locations))) {
                $data = $data->whereIn('id', json_decode(Auth::user()->locations))
                    ->where('country_id',auth()->user()->current_country)
                    ->get();
            } else {
                $data = [];
            }

        }
        return view('Admin.Stors.view', ['data' => $data]);
    }




    public function show($location_id)
    {

        $location = Locations::find($location_id);
        $countItem = DB::table('store_item_transactions')
            ->where('location_id', $location_id)
            ->groupBy('item_id')
            ->get();
        $Category = Category::where('country_id',auth()->user()->current_country)->get();

        return view('Admin.Stors.items', [
            'location' => $location,
            'countItem' => count($countItem),
            'category' => $Category
        ]);
    }

    public function transactionShow($location_id, $item_id)
    {
        $item = Items::with('units_data')->where('id', $item_id)->first();

        $transactions = transactions::whereNotIn('id', [10, 11, 2, 4])->get();



        $locations = Locations::all();
        $count = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item_id)->orderBy('id', 'desc')->count();


//        $orders = StoreItemTransactions
//            ::where('location_id', $location_id)
//            ->where('item_id', $item_id)
//            ->whereIn('transaction_type_id', [3, 4])->orderBy('id', 'desc')
//            ->first();


        $countBuy = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item_id)->whereIn('transaction_type_id', [3, 4])->orderBy('id', 'desc')->count();
        $sumBuy = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item_id)->whereIn('transaction_type_id', [3, 4])->orderBy('id', 'desc')->sum('price');

        $imports = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item_id)
            ->whereHas('transactions', function ($query) {
                $query->where('type', 2);
            })->sum('amount');
        $exports = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item_id)
            ->whereHas('transactions', function ($query) {
                $query->where('type', 1);
            })->sum('amount');
        $remidAmount = $imports - $exports;
        if ($countBuy == 0) {
            $avrage = 0;
        } else {
            $avrage = $sumBuy / $countBuy;
        }



        return view('Admin.Stors.transactions', [
            'item' => $item,
            'transactions' => $transactions,
            'locations' => $locations,
            'count' => $count,
            'remidAmount' => $remidAmount,
            'avrage' => $avrage,
//            'orders' => $orders
        ]);

    }

    public function transaction(Request $request)
    {

        ;
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');

        $data = StoreItemTransactions::with('Items')
            ->with('Locations')
            ->with('transactions')
            ->with(['orders'=> function($q){
                return $q->with('customer_data')->get();
            }])
            ->where('location_id', $request->location_id)
            ->where('item_id', $request->item_id)->orderBy('id', 'asc');


        if ($length != -1) {
            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
//                $data = $data
//                    ->where('name_ar', 'like', '%' . $searchKey . '%')
//                    ->orWhere('name_tr', 'like', '%' . $searchKey . '%');
////                ->orWhere('mobile',  'like', '%' . $searchKey . '%');

        }
        $count = StoreItemTransactions::all()->count();
        $data2['iTotalRecords'] = $count;
        $data2['iTotalDisplayRecords'] = $count;
        $data2['data'] = $data->get();
//            dd($data2);
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
//        $data =$data->get();

        return $data2;
    }

    public function validateRequest(Request $request)
    {
        $this->validate($request, [
            'item_id' => 'required',
            'transaction_id' => 'required',
            'location_id_to' => 'required_if:transaction_id,1',
            'amount' => 'required|numeric',
            'price' => 'nullable|required_if:transaction_id,3|numeric',

        ], [
            'item_id.required' => 'يرجى ادخال اسم الصنف',
            'transaction_id.required' => 'يرجى ادخال نوع الحركة',
            'amount.required' => 'يرجى ادخال الكمية ',
            'amount.numeric' => 'يرجى ادخال الكمية بشكل صحيح',
            'price.numeric' => 'يرجى ادخال السعر  بشكل صحيح',
            'price.required_if' => 'يرجى ادخال سعر الشراء  ',


        ]);
    }

    public function addTransaction(Request $request)
    {
        $this->validateRequest($request);
        $item_id = $request->item_id;
        $transaction_id = $request->transaction_id;
        $location_id_to = $request->location_id_to;
        $location_id = $request->location_id;
        $amount = $request->amount;
        $price = $request->price;
        $transaction = transactions::find($transaction_id);
        if ($transaction->type == 1) {
            $imports = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item_id)
                ->whereHas('transactions', function ($query) {
                    $query->where('type', 2);
                })->sum('amount');
            $exports = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item_id)
                ->whereHas('transactions', function ($query) {
                    $query->where('type', 1);
                })->sum('amount');
            $remidAmount = $imports - $exports;
            if ($amount > $remidAmount) {
                return 0;
            }
        }

//        $locationsDatas = Locations::where('id',$location_id)->first();
//        $location_id = $locationsDatas->id;
//        if($locationsDatas->parent_id != 0){
//            $location_id = $locationsDatas->parent_id;
//        }

        if ($transaction_id == 1) {
            $obj = new StoreItemTransactions;
            $obj->item_id = $item_id;
            $obj->transaction_type_id = 10;
            $obj->amount = $amount;
            $obj->location_id = $location_id;

            $obj->save();

            $obj2 = new StoreItemTransactions;
            $obj2->item_id = $item_id;
            $obj2->transaction_type_id = 11;
            $obj2->amount = $amount;
            $obj2->location_id = $location_id_to;
            $obj2->save();
        } elseif ($transaction_id == 3 || $transaction_id == 4) {
            $obj = new StoreItemTransactions;
            $obj->item_id = $item_id;
            $obj->transaction_type_id = $transaction_id;
            $obj->amount = $amount;
            $obj->location_id = $location_id;
            $obj->price = $price;
            $obj->save();

        } else {
            $obj = new StoreItemTransactions;
            $obj->item_id = $item_id;
            $obj->transaction_type_id = $transaction_id;
            $obj->amount = $amount;
            $obj->location_id = $location_id;

            $obj->save();
        }

        return '1';

    }

    public function deleteTransaction(Request $request)
    {

        $id = $request->id;
        $storeItemTransactions = StoreItemTransactions::find($id)->delete();
        if ($storeItemTransactions) {
            return 1;
        } else {
            return 0;
        }


    }
    public function deleteItemTransaction(Request $request)
    {
//dd($request->all());
        $id = $request->id;
        $location_id = $request->location_id;
        $storeItemTransactions = StoreItemTransactions::where('item_id',$id)->where('location_id',$location_id)->delete();
        if ($storeItemTransactions) {
            return 1;
        } else {
            return 0;
        }


    }

    public function Live(Request $request)
    {
        //return 1;
//        dd($request->all());
        $filed = $request->field;
        try {
            $obj = StoreItemTransactions::find($request->id);
            $obj->$filed = $request->value;
            $obj->save();
            return number_format(floatval($obj->$filed), 2);

        } catch (\Exception $e) {
            return -1;
        }

    }

    public function items(Request $request)
    {
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $storeItem = $request->storeItem;
        $location_id = $request->location_id;
        $category_id = $request->category_id;




        $data = Items::with('category')->withCount(['StoreItemTransactions as store_item_transactions_count' => function ($query) use ($location_id) {
            $query->where('location_id', $location_id);
        }])->where('active',1)
            ->where('country_id',\auth()->user()->current_country)
            ->orderBy('id', 'desc');


        if ($storeItem == 1) {
            $data = $data->whereHas('StoreItemTransactions', function ($query) use ($location_id) {
                $query->where('location_id', $location_id);
            });

        }
        if ($category_id > 0) {
            $data = $data->where('category_id', $category_id);
        }

        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data
                ->where('name_ar', 'like', '%' . $searchKey . '%')
                ->orWhere('barcode', 'like', $searchKey);
//                ->orWhere('mobile',  'like', '%' . $searchKey . '%');

        }
        if ($storeItem == 2) {
            $data = $data->whereHas('StoreItemTransactions', function ($query) use ($location_id) {
                $query->where('location_id', $location_id);
            });
            $items = $data->get();
            $itemsCollection = new StoreItemCollection($items);
            $itemsData = [];

            foreach ($itemsCollection as $item) {

                if ($item->quantity < $item->limit_store_buy) {
                    array_push($itemsData,  $item);
                }

            }

            $count = 1;
            $data2['data'] = $itemsData;
        } elseif ($storeItem == 3) {
//            $data = $data->whereHas('StoreItemTransactions', function ($query) use ($location_id) {
//                $query->where('location_id', $location_id);
//            });
            $data = $data->whereHas('StoreItemTransactions', function ($query)  {
                $query->where('transaction_type_id',4)->where('price',0);
            });
//            $data = $data->whereHas(['StoreItemTransactions' => function($q){
//                 $q->where('transaction_type_id',4)->where('price',0);
//            }]);
            $itemsData = $data->get();
            $count = 1;
            $data2['data'] = new StoreItemCollection($itemsData);
        } else {
            if ($length != -1) {
                $data = $data->take($length)->skip($start);
            }
            $itemsData = $data->get();
            $data2['data'] = new StoreItemCollection($itemsData);
            $count = Items::all()->count();

        }

//        dd($itemsData);
        $data2['iTotalRecords'] = $count;
        $data2['iTotalDisplayRecords'] = $count;







        //return response()->json($itemsData,200);

//dd($data2);
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
//        $data =$data->get();


        return $data2;
    }

    public function ExportPdf($location_id,$category_id)
    {
        $locations = Locations::where('id',$location_id)->first();
        $data = Items::with(['category', 'units_data','StoreItemTransactions'])->withCount(['StoreItemTransactions as store_item_transactions_count' => function ($query) use ($location_id) {
            $query->where('location_id', $location_id);
        }])

            ->orderBy('id', 'desc');

        if ($category_id > 0) {
            $data = $data->where('category_id', $category_id);
        }

        $data = $data->whereHas('StoreItemTransactions', function ($query) use ($location_id) {
            $query->where('location_id', $location_id);
        });
        $items = $data->get();
        $itemsData = [];
        foreach ($items as $item) {
            $imports = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item->id)
                ->whereHas('transactions', function ($query) {
                    $query->where('type', 2);
                })->sum('amount');
            $exports = StoreItemTransactions::where('location_id', $location_id)->where('item_id', $item->id)
                ->whereHas('transactions', function ($query) {
                    $query->where('type', 1);
                })->sum('amount');
            $remidAmount = $imports - $exports;
            if ($remidAmount < $item->limit_store_buy) {
                $item['quantity'] = $remidAmount;
                array_push($itemsData, $item);
            }

        }

        $itemsData = collect($itemsData);
 //return response()->json($itemsData,200);
//        $allData = new StoreItemCollection($itemsData);



        $pdf = PDF::loadView('Admin.Stors.Export_pdf', ['data' => $itemsData,
            'locations' => $locations
            ]);
        //$pdf->save(storage_path().'_filename.pdf');

        return $pdf->stream('document.pdf');
    }

}
