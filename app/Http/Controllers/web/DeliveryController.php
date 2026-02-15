<?php

namespace App\Http\Controllers\web;

use App\Customer;
use const App\Http\Controllers\API\INTERNAL_ERROR;
use const App\Http\Controllers\API\OK;
use App\Locations;
use App\DeliveryTeam;
use App\RequestsToUupdateAddresses;
use App\CustomerAddresses;
use App\Repositories\Customer\ICustomerRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;


class DeliveryController extends Controller
{
    //
    public $obj;

    public function __construct(ICustomerRepository $customer)
    {
        $this->obj = $customer;
    }

    public function map(){
        $data = DeliveryTeam::where('country_id',\auth()->user()->current_country)->get();

        return view('Admin.DeliveryTeam.map',['data'=>$data]);
    }

    public function index()
    {

        return view('Admin.DeliveryTeam.view');
    }
    public function updateLocationView()
    {

        return view('Admin.UpdateLocationCustomers.view');

    }
    public function updateCustomerLocationData(Request $request)
    {
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data = RequestsToUupdateAddresses::orderBy('id', 'desc')->with('CustomerAddresse.Customer');
        if ($length != -1) {
            $data = $data->take($length)->skip($start);
        }

        $count = RequestsToUupdateAddresses::all()->count();
        $data2['iTotalRecords'] = $count;
        $data2['iTotalDisplayRecords'] = $count;

        $data = $data->get();
        $newData=[];
        //return $data[0]->customer;
        foreach ($data as $row){
            if($row->CustomerAddresse->customer->country_id == \auth()->user()->current_country){
                $newData[] = $row;
            }
        }

        $data2['data'] = $newData;
//        dd($data2);
        return $data2;
    }

    public function all2(Request $request)
    {
        $roles = str_replace('[','',auth()->user()->locations);
        $roles = str_replace(']','',$roles);
        $loc = explode(',',$roles);

        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');

        $data = DeliveryTeam::where('country_id',\auth()->user()->current_country)->orderBy('id', 'desc');

        if(auth()->user()->locations != 1){
            $data->WhereIn('location_id',$loc);
        }


        if ($length != -1) {
            $data = $data->take($length)->skip($start);
        }
        if (isset($search['value']) && $search['value'] != null) {
            $searchKey = $search['value'];
            $data = $data->
            whereRaw("full_name  like '%$searchKey%'")
//               ->where('first_name',  'like', '%' . $searchKey . '%')
//               ->orWhere('last_name',  'like', '%' . $searchKey . '%')
                ->orWhere('mobile', 'like', '%' . $searchKey . '%');

        }
        $countAll = DeliveryTeam::all()->count();
        $data2['iTotalRecords'] = $countAll;
        $data2['iTotalDisplayRecords'] = $countAll;
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
        $data = $data->get();


        $data2['data'] = $data;
        return $data2;
    }

    public function show($id)
    {
        $data = DeliveryTeam::findOrFail($id);
        //dd(auth()->user()->current_country);
        $locations = Locations::where('country_id',auth()->user()->current_country)->get();
        //dd($data[0]);
        $array = [];
        if(is_array(json_decode(auth()->user()->locations))  && auth()->user()->role_id != 4 &&   auth()->user()->role_id != 5){
            foreach ($locations as $location){
                if (in_array($location->id,json_decode(auth()->user()->locations))) {
                    array_push($array,$location);
                }
            }
            ;
        } else{
            $array = $locations;
        }
        return view('Admin.DeliveryTeam.edit', ['data' => $data,
            'locations' => $array
            ]);
    }

    public function insert(Request $request)
    {

        $this->validate($request, [
            'full_name' => 'required',
            'mobile' => 'required|unique:delivery_team',
            'type' => 'required',
//            'vehicle_type' => 'required',
//            'vehicle_number' => 'required',
            'location_id' => 'required|exists:locations,id',
            'password' => 'required|string|min:6',

        ], [
            'full_name.required' => 'يرجى ادخال الاسم كاملا',
            'mobile.required' => 'يرجى ادخال رقم الجوال',
            'vehicle_type.required' => 'يرجى ادخال نوع العربة',
            'vehicle_number.required' => 'يرجى ادخال رقم العربة',
        ]);

        $obj = new DeliveryTeam();
        $obj->full_name = $request->full_name;
        $obj->mobile = $request->mobile;
        $obj->type = $request->type;
        $obj->vehicle_type = $request->vehicle_type;
        $obj->vehicle_number = $request->vehicle_number;
        $obj->lang = $request->lang;
        $obj->location_id = $request->location_id;
        $obj->country_id = auth()->user()->current_country;
        $obj->password = $request->password;
        $obj->access_token = bin2hex(openssl_random_pseudo_bytes(64));

        $obj->save();

        return redirect()->route('delivery.view')->with('success', 'تمت عملية الاضافة بنجاح');

    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'full_name' => 'required',
            'mobile' => 'required',
            'type' => 'required',
//            'vehicle_type' => 'required',
//            'vehicle_number' => 'required',
            'location_id' => 'required|exists:locations,id',
            'new_password' => 'string|min:6',

        ], [
            'full_name.required' => 'يرجى ادخال الاسم كاملا',
            'mobile.required' => 'يرجى ادخال رقم الجوال',
            'vehicle_type.required' => 'يرجى ادخال نوع العربة',
            'vehicle_number.required' => 'يرجى ادخال رقم العربة',
        ]);


        $obj = DeliveryTeam::find($id);
        $obj->full_name = $request->full_name;
        $obj->mobile = $request->mobile;
        $obj->type = $request->type;
        $obj->vehicle_type = $request->vehicle_type;
        $obj->vehicle_number = $request->vehicle_number;
        $obj->lang = $request->lang;
        $obj->location_id = $request->location_id;
        if(!empty($request->new_password)){
            $obj->password = $request->new_password;
        }

        $obj->save();

        return redirect()->route('delivery.view')->with('success', 'تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:delivery_team,id',
        ]);
        DeliveryTeam::where('id', '=', $request->id)->delete();
    }

    public function activation(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:delivery_team,id',
            'active' => 'required',
        ]);
        $obj = DeliveryTeam::find($request->id);
        if ($request->active == 1) {
            $obj->status = 0;
            $obj->save();
            return 0;
        } else {
            $obj->status = 1;
            $obj->save();
            return 1;
        }

    }
    public function updateLocation(Request $request)
    {
        $address = RequestsToUupdateAddresses::where('id', $request->id)->first();

        try {
            if ($address) {
                $address->status = $request->status;
                if ($request->status == 1) {
                    $customerAddresses = CustomerAddresses::where('id', $address->customer_address_id)->first();

                    if ($customerAddresses) {

                        $customerAddresses->latitude = $address->latitude;
                        $customerAddresses->longitude = $address->longitude;
                        $customerAddresses->compound_name = $address->compound_name;
                        $customerAddresses->building_number = $address->building_number;
                        $customerAddresses->apartment_number = $address->apartment_number;
                        $customerAddresses->floor_number = $address->floor_number;
                        $customerAddresses->other_details = $address->other_details;
                        $customerAddresses->save();
                        $address->save();
                        return 1;
                    }

                }else{
                    $address->save();
                    return 1;
                }
            } else {
                return 0;
            }


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

    }



    public function add()
    {
        $locations = Locations::where('country_id',\auth()->user()->current_country)->get();
        $array = [];
        if(is_array(json_decode(auth()->user()->locations))  && auth()->user()->role_id != 4 &&   auth()->user()->role_id != 5){
            foreach ($locations as $location){
                if (in_array($location->id,json_decode(auth()->user()->locations))) {
                    array_push($array,$location);
                }
            }
            ;
        } else{
            $array = $locations;
        }
        return view('Admin.DeliveryTeam.add', [
            'locations' => $array
        ]);
    }


    public function Newinsert(Request $request)
    {

        $this->validate($request, [
            'full_name' => 'required',
            'mobile' => 'required',
            'type' => 'required',
//            'vehicle_type' => 'required',
//            'vehicle_number' => 'required',
            'location_id' => 'required|exists:locations,id',
            'password' => 'required|string|min:6',

        ], [
            'full_name.required' => 'يرجى ادخال الاسم كاملا',
            'mobile.required' => 'يرجى ادخال رقم الجوال',
            'vehicle_type.required' => 'يرجى ادخال نوع العربة',
            'vehicle_number.required' => 'يرجى ادخال رقم العربة',
        ]);

        $obj = new DeliveryTeam();
        $obj->full_name = $request->full_name;
        $obj->mobile = $request->mobile;
        $obj->type = $request->type;
        $obj->vehicle_type = $request->vehicle_type;
        $obj->vehicle_number = $request->vehicle_number;
        $obj->lang = $request->lang;
        $obj->location_id = $request->location_id;
        $obj->country_id = auth()->user()->current_country;
        $obj->password = $request->password;
        $obj->status = 1;

        $obj->save();

        return redirect()->route('delivery.view')->with('success', 'تمت عملية الاضافة بنجاح');

    }
    public function Newupdate(Request $request, $id)
    {
        $this->validate($request, [
            'full_name' => 'required',
            'mobile' => 'required',
            'type' => 'required',
//            'vehicle_type' => 'required',
//            'vehicle_number' => 'required',
            'location_id' => 'required|exists:locations,id',
            'new_password' => 'nullable|string|min:6',

        ], [
            'full_name.required' => 'يرجى ادخال الاسم كاملا',
            'mobile.required' => 'يرجى ادخال رقم الجوال',
            'vehicle_type.required' => 'يرجى ادخال نوع العربة',
            'vehicle_number.required' => 'يرجى ادخال رقم العربة',
        ]);


        $obj = DeliveryTeam::find($id);
        $obj->full_name = $request->full_name;
        $obj->mobile = $request->mobile;
        $obj->type = $request->type;
        $obj->vehicle_type = $request->vehicle_type;
        $obj->vehicle_number = $request->vehicle_number;
        $obj->lang = $request->lang;
        $obj->location_id = $request->location_id;
        if(!empty($request->new_password)){
            $obj->password = $request->new_password;
        }

        $obj->save();

        return redirect()->route('delivery.view')->with('success', 'تمت عملية التعديل بنجاح');

    }

}
