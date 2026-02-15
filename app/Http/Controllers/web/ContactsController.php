<?php

namespace App\Http\Controllers\web;

use App\Repositories\Contacts\IContactsRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Customer;
use App\Contacts;


class ContactsController extends Controller
{
    //
    public $obj;

    public function __construct(IContactsRepository $category)
    {
        $this->obj = $category;
    }

    public function index()
    {

        Contacts::whereHas('customer_data', function ($q) {
            return $q->where('country_id', auth()->user()->current_country);
        })->where('type', 0)->update([
            'type' => 1
        ]);

        $data = Contacts::whereHas('customer_data', function ($q) {
            return $q->where('country_id', auth()->user()->current_country);
        });
        if (is_array(json_decode(auth()->user()->locations)) && auth()->user()->role_id != 4 && auth()->user()->role_id != 5) {
            $data =   $data->whereHas('customer_data.address_data', function ($query)   {
                $query->whereIn('location_id',json_decode(auth()->user()->locations));
            });

        }
        $data = $data->where('type', 1)->OrderBy('id', 'desc')->get();

//        $data = $this->obj->index();
        return view('Admin.Contacts.view', ['data' => $data]);
    }

    public function newMessage()
    {
        $data = $this->obj->newMessage();
        return $data;
    }


    public function show($id)
    {
        $data = $this->obj->show($id);
        return view('Admin.Contacts.edit', ['data' => $data[0]]);
    }

    public function showMessageFromCustomer($customer_id)
    {

        $data = $this->obj->showMessageFromCustomer($customer_id);
        $customer = Customer::find($customer_id);
        return view('Admin.Contacts.showMessages', ['data' => $data, 'customer' => $customer]);
    }


    public function update(Request $request, $id)
    {

        $this->validate($request, [
            'name_ar' => 'required',
            'name_tr' => 'required'
        ], [
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
        ]);

        $this->obj->update($request, $id);

        return redirect()->route('category.view')->with('success', 'تمت عملية التعديل بنجاح');

    }

    public function delete(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:contacts,id',
        ]);
        $this->obj->delete($request->id);
    }

}
