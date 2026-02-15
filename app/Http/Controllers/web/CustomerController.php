<?php

namespace App\Http\Controllers\web;

use App\Customer;
use App\Locations;
use App\Category;
use App\CountryPlaces;
use App\Places;
use App\CustomerPlaces;
use App\Repositories\Customer\ICustomerRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;


class CustomerController extends Controller
{
    //
    public $obj;

    public function __construct(ICustomerRepository $customer)
    {
        $this->obj = $customer;
    }

    public function index(){
        $data = $this->obj->index();
        $categories  = Category::where('country_id',auth()->user()->current_country)->get();
        return view('Admin.Customer.view',['data'=>$data,'categories'=>$categories]);
    }
    public function all2(Request $request){
        $length = $request->get('length');
        $start = $request->get('start');
        $search = $request->get('search');
        $data =  Customer::where('country_id',auth()->user()->current_country)->orderBy('id', 'desc');
        if(is_array(json_decode(auth()->user()->locations))  && auth()->user()->role_id != 4 &&   auth()->user()->role_id != 5) {

            $data =   $data->whereHas('address_data', function ($query) use ($request) {
                $query->whereIn('location_id',json_decode(auth()->user()->locations));
            });

        }
        if (isset($search['value']) && $search['value']  != null) {
            $searchKey = $search['value'];
            $data =  $data->where(function ($q) use ($searchKey) {
                    $q->whereRaw("concat(first_name, ' ', last_name) like '%$searchKey%'")
                        ->orWhere('version_name',  'like', '%' . $searchKey . '%')
                        ->orWhere('mobile',  'like', '%' . $searchKey . '%')
                        ->orWhere('model',  'like', '%' . $searchKey . '%')
                        ->orWhere('version',  'like', '%' . $searchKey . '%');
                    if(strpos($searchKey,'مفعل') !== false){
                        $q->orWhere('active', 1);
                    }elseif(strpos($searchKey,'غير') !== false){
                        $q->orWhere('active', 0);
                    }elseif(strpos($searchKey,'IOS') !== false){
                        $q->orWhere('type', 2);
                    }elseif(strpos($searchKey,'Android') !== false){
                        $q->orWhere('type', 1);
                    }
                });







        }
        $count = count($data->get());

        $data2['iTotalRecords'] =  $count;
        $data2['iTotalDisplayRecords'] = $count;
//        $data2['sEcho'] = 2;
//        $data2['sColumns'] = '';
        if($length != -1){
            $data =$data->take($length)->skip($start);
        }
        $data =$data->get();
        $locations = Locations::where('active',1)
            ->where('country_id',auth()->user()->current_country)
            ->get();
        $array = [];
        foreach ($data as $item){
            $a['id'] = $item['id'];
            $a['full_name'] = $item['first_name'] . ' ' . $item['last_name'];

            $a['mobile'] = $item['mobile'];
            $a['type'] = $item['type'];
            $a['version_name'] = $item['version_name'];
            $a['active'] = $item['active'];
            $a['created_at'] = $item['created_at']->diffForHumans() ;
            $a['block'] = ["active"=>$item['active'],"id"=>$item['id']] ;
//             = $item['region'] != 0 ? Locations::find() :"" ;
            if($item['region']){
              $Location =   Locations::find($item['region']) ;
              $Location = $Location['name_ar'];
            }else{
                $Location =  trans('panel.NOSelected');
            }
            $a['region'] = $Location;
            $a['model'] = !is_null($item['model']) ? $item['model'] : trans('panel.NOSelected');
            $a['version'] = !is_null($item['version']) ? $item['version'] : trans('panel.NOSelected');
            $a['lang'] = $item['lang'] == 1 ?  trans('panel.ar1') :  trans('panel.tr1');

            array_push($array ,$a);
        }

        $data2['data'] =$array;
         return $data2;
    }

    public function show($id){
        $data = $this->obj->show($id);
        $ids = CountryPlaces::where('country_id',$data[0]->country_id)->pluck('place_id');
        $places = Places::whereIn('id',$ids)->get();
        //$customer_places = CustomerPlaces::where('customer_id',$id)->get();
        return view('Admin.Customer.edit',[
            'data'=>$data[0],
            'places' => $places,
            //'customer_places' => $customer_places
        ]);
    }


    public function update(Request $request){
        return $this->obj->update($request);
    }

    public function updateName(Request $request,$id){
        $this->validate($request,[
            'first_name' => 'required',
            'last_name' => 'required',
        ],[
            'first_name.required' => 'يرجى ادخال الاسم الأول',
            'last_name.required' => 'يرجى ادخال الاسم الأخير',

        ]);
        $x = $this->obj->updateName($request,$id);
        return redirect()->route('customer.edit',$id)->with('success','تمت عملية التعديل بنجاح');

    }

    public function activation(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:customer,id',
            'active' => 'required',
        ]);

        if($request->active == 1){
            return $this->obj->activation($request->id,0);
        }else{
            return $this->obj->activation($request->id,1);
        }

    }

    public function activation_all(Request $request){
        $ids = $request->input('ids');
        foreach ($ids as $id){
            $this->obj->activation($id,$request->type);
        }
        return 1;
    }

    public function delete(Request $request){
        $this->validate($request,[
            'id' => 'required|exists:customer,id',
        ]);
        $this->obj->delete($request->id);
    }


    public function delete_all(Request $request){
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

}
