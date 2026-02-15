<?php

namespace App\Http\Controllers\web;

use App\Role;
use App\RoleUser;
use App\Country;
use const App\Http\Controllers\API\INTERNAL_ERROR;
use const App\Http\Controllers\API\OK;
use App\Locations;
use App\User;
use App\RequestsToUupdateAddresses;
use App\CustomerAddresses;
use App\Repositories\Customer\ICustomerRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;


class UserCountryController extends Controller
{
    //

    public function index()
    {
        return view('Admin.UserCountries.view');
    }

    public function all(Request $request)
    {
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data = User::where('role_id',5)->orderBy('id', 'desc');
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

        $data = $data->get();
        $data2['iTotalRecords'] = count($data);
        $data2['iTotalDisplayRecords'] = count($data);;
        $data2['data'] = $data;
        return $data2;
    }

    public function show($id)
    {
        $data = User::findOrFail($id);
        $country = Country::all();

        return view('Admin.UserCountries.edit', ['data' => $data,
            'country' => $country
        ]);
    }

    public function delete(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:users,id',
        ]);
        User::where('id', '=', $request->id)->delete();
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

    public function add()
    {

        $country = Country::all();
        return view('Admin.UserCountries.add', [
            'country' => $country,
        ]);
    }


    public function insert(Request $request)
    {

        $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'countries' => 'required',
            'langs' => 'required',
        ], [
        ]);

        $obj = new User();
        $obj->name = $request->name;
        $obj->email = $request->email;
        $obj->role_id =5;
        $obj->locations =1;
        $obj->password = Hash::make($request->password);
        if($request->countries){
            foreach ($request->countries as $co){
                $country[]= $co;
            }
        }

        $langs = [];
        foreach ($request->langs as $lang){
            $langs[]= $lang;
        }
        $obj->langs = implode(',',$langs);

        $obj->current_country = $request->countries[0];
        $obj->countries = json_encode($country);

        $obj->save();
        $objRoleUser = new RoleUser();
        $objRoleUser->user_id =$obj->id;
        $objRoleUser->role_id =5;
        $objRoleUser->save();

        return redirect()->route('userCountry.index')->with('success', 'تمت عملية الاضافة بنجاح');

    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'countries' => 'required',
            'langs' => 'required',
            'new_password' => 'nullable|string|min:6',

        ], [

        ]);


        $obj = User::find($id);
        $obj->name = $request->name;
        $obj->email = $request->email;

        if(!empty($request->new_password)){
            $obj->password = Hash::make($request->new_password);
        }

        if($request->countries){
            foreach ($request->countries as $co){
                $country[]= $co;
            }
        }
        $langs = [];
        foreach ($request->langs as $lang){
            $langs[]= $lang;
        }
        $obj->langs = implode(',',$langs);

        $obj->current_country = $request->countries[0];
        $obj->countries = json_encode($country);

        $obj->save();

        return redirect()->route('userCountry.index')->with('success', 'تمت عملية التعديل بنجاح');

    }


    public function changeCountry(Request $request){
        $this->validate($request, [
            'id' => 'required|exists:country,id'

        ], [

        ]);

        $obj = User::find(auth()->id());
        $obj->current_country = $request->id;
        $obj->save();

        return response()->json('1',200);

    }

}
