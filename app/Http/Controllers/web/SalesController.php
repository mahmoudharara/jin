<?php

namespace App\Http\Controllers\web;

use App\Customer;
use App\Locations;
use App\Items;
use App\OrderItems;
use App\Repositories\Customer\ICustomerRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use App\Http\Resources\StoreItemCollection;


class SalesController extends Controller
{


    public function index(){

        return view('Admin.Sales.view' );
    }
    public function all(Request $request){
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');

        $data =  Items::with(['category'])->where('country_id',auth()->user()->current_country)->with('units_data')->orderBy('id', 'desc');
        $counts =  Items::where('country_id',auth()->user()->current_country)->count();


//        dd($data->itemSales()->sum('quantity'));
        if($length != -1){
            $data =$data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value']  != null) {
            $searchKey = $search['value'];
           $data =  $data->where('name_ar',  'like', '%' . $searchKey . '%')->orWhere('name_tr',  'like', '%' . $searchKey . '%');

        }

        $data2['iTotalRecords'] =  $counts;
        $data2['iTotalDisplayRecords'] = count($data->get());
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
        /*if(empty($request->start)){
            $data2['data'] =$data->get()->makeVisible('sales');
        }else{
            $data2['data'] =$data->with(['SalesData'=>function ($q) use ($request) {
                return $q->where('order_date','>=',date('Y-m-d',strtotime($request->start)))
                    ->orWhere('order_date','<=',date('Y-m-d',strtotime($request->end)))
                    ->get();
            }])->get()->makeVisible('sales');
        }*/
//        $data2['data'] =$data->get()->makeVisible('sales');

        $data2['data'] = new StoreItemCollection($data->get()->makeVisible('sales'));
//        dd($itemsCollection);




//        $array = [];
//        foreach ($data as $item){
//            $a['id'] = $item['id'];
//            $a['full_name'] = $item['first_name'] . ' ' . $item['last_name'];
//
//            $a['mobile'] = $item['mobile'];
//            $a['type'] = $item['type'];
//            $a['version_name'] = $item['version_name'];
//            $a['active'] = $item['active'];
//            $a['created_at'] = $item['created_at']->diffForHumans() ;
//            $a['block'] = ["active"=>$item['active'],"id"=>$item['id']] ;
////             = $item['region'] != 0 ? Locations::find() :"" ;
//            if($item['region']){
//              $Location =   Locations::find($item['region']) ;
//              $Location = $Location['name_ar'];
//            }else{
//                $Location ="غير محدد";
//            }
//            $a['region'] = $Location;
//            array_push($array ,$a);
//        }

//        $data2['data'] =$array;
        //$data2['data'] =$array;
        return $data2;
    }

    public function orderItem($id){
//       $orderItem  =OrderItems::where('item_id',$id)->get();
       $data['id'] = $id;
       $data['item'] = Items::find($id);
        return view('Admin.Sales.orderItem',$data );
    }




    public function allOrderItem($id){
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data =  OrderItems::with(['order'=>function($q){
            return $q->with('customer_data')->get();
        },'Items'])->where('item_id' ,$id ) ;



        if($length != -1){
            $data =$data->take($length)->skip($start);
        }

        if (isset($search['value']) && $search['value']  != null) {
            $searchKey = $search['value'];
            $data =  $data->where('order_id',  'like', '%' . $searchKey . '%') ;

        }

        $counts =  OrderItems::where('item_id' ,$id )->count();
        $data2['iTotalRecords'] =  $counts;
        $data2['iTotalDisplayRecords'] = $counts;
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
        // dd($data->get());

        $data2['data'] =$data->get();


        return $data2;
    }

}
