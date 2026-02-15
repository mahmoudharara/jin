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


class UsersController extends Controller
{
    //

    public function index()
    {
        return view('Admin.Users.view');
    }

    public function all2(Request $request)
    {
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data = User::where('current_country',auth()->user()->current_country)->whereNotIn('role_id' ,[4,5])->orderBy('id', 'desc');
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
        $countAll = User::where('id','>',2)->get()->count();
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
        $data = User::findOrFail($id);
        //$location = Locations::all();

        $location = Locations::where('country_id',auth()->user()->current_country)->get();
        if(auth()->user()->role_id > 4){
            $country = Country::whereIn('id',json_decode(auth()->user()->countries))->get();
        }else{
            $country = Country::all();
        }



        $Roles = Role::where('id','>',5)->where('country_id',auth()->user()->current_country)->get();
        $roles = str_replace('[','',$data->locations);
        $roles = str_replace(']','',$roles);
        $loc = explode(',',$roles);


        //dd($data[0]);
        return view('Admin.Users.edit', ['data' => $data,
            'locations' => $location,
            'roles' => $Roles,
            'loc' => $loc,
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

        //return json_decode(auth()->user()->countries);
        $location = Locations::where('country_id',auth()->user()->current_country)->get();

        $Roles = Role::where('id','>',5)->where('country_id',auth()->user()->current_country)->get();

        return view('Admin.Users.add', [
            'locations' => $location,
            'roles' => $Roles,
        ]);
    }


    public function Newinsert(Request $request)
    {

        $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'location_id' => 'required',
            'langs' => 'required',
            'role_id' => 'required|exists:roles,id'

        ], [

        ]);

        $obj = new User();
        $obj->name = $request->name;
        $obj->email = $request->email;
        $obj->role_id = $request->role_id;
        $obj->password = Hash::make($request->password);
        $langs = [];
        foreach ($request->langs as $lang){
            $langs[]= $lang;
        }
        $obj->langs = implode(',',$langs);
        $role = [];
        if($request->location){
            $obj->locations = 1;
        }else{
           foreach ($request->location_id as $loc){
               $role[]= $loc;
           }
           $roles = implode(',',$role);
           $obj->locations = "[".$roles."]";
        }

        $country[]= auth()->user()->current_country;

        $obj->current_country =auth()->user()->current_country;
        $obj->countries = json_encode($country);

        $obj->save();
        $objRoleUser = new RoleUser();
        $objRoleUser->user_id =$obj->id;
        $objRoleUser->role_id =$request->role_id;
        $objRoleUser->save();

        return redirect()->route('users.view')->with('success', 'تمت عملية الاضافة بنجاح');

    }
    public function Newupdate(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'location_id' => 'required',
            'langs' => 'required',
            'role_id' => 'required|exists:roles,id',
            'new_password' => 'nullable|string|min:6',

        ], [

        ]);


        $obj = User::find($id);
        $obj->name = $request->name;
        $obj->email = $request->email;
        $obj->role_id = $request->role_id;

        $langs = [];
        foreach ($request->langs as $lang){
            $langs[]= $lang;
        }
        $obj->langs = implode(',',$langs);

        $role = [];
        if($request->location){
            $obj->locations = 1;
        }else{
            foreach ($request->location_id as $loc){
                $role[]= $loc;
            }
            $roles = implode(',',$role);
            $obj->locations = "[".$roles."]";
        }
        if(!empty($request->new_password)){
            $obj->password = Hash::make($request->new_password);
        }


        $obj->save();

        return redirect()->route('users.view')->with('success', 'تمت عملية التعديل بنجاح');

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
