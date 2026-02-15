<?php
namespace App\Repositories\Customer;

use App\Contacts;
use App\Customer;
use App\CustomerAddresses;
use App\OrderItems;
use App\Orders;
use App\CustomerPlaces;
use App\Providers\FCMServiceProvider;
use Illuminate\Support\Facades\Auth;

class CustomerRepository implements ICustomerRepository {

    private $FCM;
    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
    }

    public function index()
    {
        // TODO: Implement index() method.

//        return Customer::where('status',1)->OrderBy('id','desc')->get();
        return Customer::OrderBy('id','desc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Customer();
        $obj->mobile = $request->mobile;
        $obj->verify_code = rand(pow(10, 4-1), pow(10, 4)-1);
        $obj->active = 0;
        $obj->save();

        $address = new CustomerAddresses();

        $address->customer_id = $obj->id;
        $address->name = 'المنزل';
        $address->latitude = '';
        $address->longitude = '';
        $address->compound_name = '';
        $address->building_number = '';
        $address->apartment_number = '';
        $address->floor_number = '';
        $address->other_details = '';
        $address->save();

        $address1 = new CustomerAddresses();
        $address1->customer_id = $obj->id;
        $address1->name = 'العمل';
        $address1->latitude = '';
        $address1->longitude = '';
        $address1->compound_name = '';
        $address1->building_number = '';
        $address1->apartment_number = '';
        $address1->floor_number = '';
        $address1->other_details = '';
        $address1->save();
        return $obj;
    }

    public function update($request)
    {
        $obj = CustomerAddresses::find($request->id);
//        $obj->compound_name = $request->compound_name;
//        $obj->building_number = $request->building_number;
//        $obj->apartment_number = $request->apartment_number;
//        $obj->floor_number = $request->floor_number;
//        $obj->other_details = $request->other_details;
        $obj->latitude = $request->lat;
        $obj->longitude = $request->long;
        $obj->save();

        if($obj){
            CustomerPlaces::where('address_id',$obj->id)
                ->where('customer_id',$request->customer_id)
                ->delete();
            foreach ($request->places_ids as $key => $value) {
                if($request->places[$key]){
                    $insert[] = [
                        'customer_id' => $request->customer_id,
                        'address_id' => $obj->id,
                        'place_id' => $value,
                        'details' => $request->places[$key],
                    ];
                }
            }
            if(isset($insert)){
                CustomerPlaces::insert($insert);
            }


        }

        return 1;
    }

    public function updateName($request,$id)
    {
        $obj = Customer::find($id);
        $obj->first_name = $request->first_name;
        $obj->last_name = $request->last_name;
        $obj->notes = $request->notes;
        $obj->save();

        return 1;
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.
        $this->FCM->ChangeCustomerStatus($id,3);

        Customer::where('id','=',$id)->delete();
        //Orders::where('customer_id',$id)->delete();
       // Contacts::where('customer_id',$id)->delete();

    }

    public function show($id)
    {
        return Customer::with(['address_data' => function($q){
            return $q->with('Places')->get();
        }])->where('id','=',$id)->get();
    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.
        Customer::whereIn('id',$id)->delete();
        //Orders::whereIn('customer_id',$id)->delete();
        //Contacts::whereIn('customer_id',$id)->delete();
    }

    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Customer::find($id);
            $obj->active = 1;
            $obj->save();
            $this->FCM->ChangeCustomerStatus($id,1);
            return 1;
        }else{
            $obj = Customer::find($id);
            $obj->active = 0;
            $obj->save();
            $this->FCM->ChangeCustomerStatus($id,2);
            return 0;
        }

    }
}
