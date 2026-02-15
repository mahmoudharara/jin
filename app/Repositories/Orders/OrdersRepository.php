<?php
namespace App\Repositories\Orders;

use App\OrderItems;
use App\Orders;
use App\StoreItemTransactions;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrdersRepository implements IOrdersRepository {

    public function index()
    {
        // TODO: Implement index() method.
        $roles = str_replace('[','',auth()->user()->locations);
        $roles = str_replace(']','',$roles);
        $loc = explode(',',$roles);

        $data =  Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->with(['customer_data','location_data','time_data','Items_data'])->whereNotIn('order_date', [Carbon::now()->format('Y-m-d'),Carbon::now()->addDay()->format('Y-m-d')])->OrderBy('id','desc');
        if(auth()->user()->locations != 1){
            $data->WhereIn('location_id',DB::table('location_data')->WhereIn('location_id',$loc)->pluck('id')->toArray());
        }
        //dd($data->limit(3)->get());
        return $data->get();
    }


    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Orders();
        $obj->text_ar = $request->text_ar;
        $obj->text_tr = $request->text_tr;

        if($request->hasFile('image_ar') ){
            $image = $request->file('image_ar');
            $new_image = time()."_ar.".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }

        if($request->hasFile('image_tr') ){
            $image = $request->file('image_tr');
            $new_image = time()."_tr.".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }
        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }
        $obj->user_id = Auth::id();
        $obj->save();
        return $obj;
    }

    public function update($request,$id)
    {
        // TODO: Implement update() method.
        $obj = Orders::find($id);
        $obj->text_ar = $request->text_ar;
        $obj->text_tr = $request->text_tr;
        if($request->hasFile('image_ar') and $request->file('image_ar') != $request->old_image_ar){
            $image = $request->file('image');
            $new_image = time()."_ar.".$request->file('image_ar')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_ar = $new_image;
        }

        if($request->hasFile('image_tr') and $request->file('image_tr') != $request->old_image_tr){
            $image = $request->file('image');
            $new_image = time()."_tr.".$request->file('image_tr')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            $obj->image_tr = $new_image;
        }
        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }

        $obj->save();
        return $obj;
    }


    public function delete($id)
    {
        // TODO: Implement delete() method.

        $orderData = Orders::where('id','=',$id)->first();
        $items =      OrderItems::where('order_id','=',$id)->get();
        Orders::where('id','=',$id)->delete();
        OrderItems::where('order_id','=',$id)->delete();
        foreach ($items as $item) {

            $storeItemTransaction = new  StoreItemTransactions();
            $storeItemTransaction->order_id =$id;
            $storeItemTransaction->transaction_type_id = 8;
            $storeItemTransaction->location_id =  json_decode($orderData->data)->location->location_id;
            $storeItemTransaction->amount = $item->quantity;
            $storeItemTransaction->item_id = $item->item_id;
            $storeItemTransaction->save();
        }
    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.

        Orders::whereIn('id',$id)->delete();
    }

    public function show($id)
    {
        return Orders::with(['customer_data' => function($qq){
            return $qq->with(['address_data' => function($q){
                return $q->with('Places')->get();
            }])->get();
        },'location_data','time_data','Items_data.Items',])->where('id','=',$id)->get();
    }


    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Orders::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Orders::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }
    public function ordersDaily()
    {
        // TODO: Implement index() method.
        return Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->with(['customer_data','location_data.location'])
//            ->where('order_type',2)
           ->whereDate('order_date',Carbon::now())
            ->OrderBy('order_time_id','desc')->get();

    }    public function ordersTomorrow()
    {
        // TODO: Implement index() method.
        return Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->with(['customer_data','location_data.location'])
//            ->where('order_type',2)
           ->whereDate('order_date',Carbon::now()->addDay())
            ->OrderBy('order_time_id','desc')->get();

    }

    public function ordersDailyNarby()
    {
        // TODO: Implement index() method.
        return Orders::whereHas('customer_data',function ($q){
            return $q->where('country_id',\auth()->user()->current_country);
        })->with(['customer_data','location_data.location'])->whereDate('order_date',Carbon::now())->get();

    }


}
