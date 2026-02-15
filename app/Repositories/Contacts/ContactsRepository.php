<?php
namespace App\Repositories\Contacts;

use App\Contacts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContactsRepository implements IContactsRepository {

    public function index()
    {
        // TODO: Implement index() method.
        Contacts::whereHas('customer_data',function ($q){
            return $q->where('country_id',auth()->user()->current_country);
        })->where('type',0)->update([
            'type' => 1
        ]);
        
        return Contacts::whereHas('customer_data',function ($q){
          return $q->where('country_id',auth()->user()->current_country);
        })
        ->where('type',1)->OrderBy('id','desc')->get();
    }

    public function newMessage()
    {
        // TODO: Implement index() method.

        return Contacts::where('type',0)->count();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Contacts();
        $obj->name = $request->name;
        $obj->user_id = Auth::id();
        $obj->save();
        return $obj;
    }

    public function update($request,$id)
    {
        // TODO: Implement update() method.
        $obj = Contacts::find($id);
        $obj->name_ar = $request->name_ar;
        $obj->name_tr = $request->name_tr;
        $obj->save();
        return $obj;
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.

        Contacts::where('id','=',$id)->delete();
    }

    public function show($id)
    {
        return Contacts::where('id','=',$id)->get();
    }

    public function showMessageFromCustomer($customer_id)
    {
        return Contacts::where('customer_id','=',$customer_id)->orderBy('id','desc')->get();
    }
}
