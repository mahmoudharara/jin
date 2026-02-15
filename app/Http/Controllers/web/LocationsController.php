<?php

namespace App\Http\Controllers\web;

use App\Country;
use App\TimeWorking;
use App\TimeWorkingDaily;
use App\LocationsWorkTime;
use App\CustomerAddresses;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use App\LocationData;
use App\Locations;
use Illuminate\Support\Facades\Validator;
use App\Providers\FCMServiceProvider;


class LocationsController extends Controller
{
    private $FCM;

    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
    }

    public function validateRequest(Request $request)
    {
        Validator::extend('greater_than', function ($attribute, $value, $parameters) {

            $other = $request->get($parameters[0]);

//            if ($other == null) {
//                return 1;
//            } else {
//                return isset($other) and (intval($value) >= intval($other) or intval($value) == -1);
//
//
//            }

        });


        $this->validate($request, [
//            'name_ar' => 'required',
//            'name_tr' => 'required',
            //'working' => 'required',
            'close_time' => 'required',
            //'country_id' => auth()->id() == 1 ? 'required' : '',

//          'delivery_price' =>'required|greater_than:delivery_price_after',
            'delivery_prices.*' => 'required|greater_than:delivery_prices_after',
            'status_price.*' => 'required',
        ], [
            'country_id.required' => 'يرجى اختيار الدولة',
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'working.required' => 'يرجى اختيار أوقات التوصيل',
            'delivery_price.required' => 'يرجى ادخال سعر التوصيل ',
            'delivery_price.greater_than' => 'يرجى ادخال سعر التوصيل اكبر من سعر التوصيل بعد الخصم',
            'delivery_prices.required' => 'يرجى ادخال سعر التوصيل ',
            'delivery_prices.greater_than' => 'يرجى ادخال سعر التوصيل اكبر من سعر التوصيل بعد الخصم',

        ]);
    }

    public function ViewLocation()
    {

        $locations = Locations::where('country_id', auth()->user()->current_country)->get();
        $array = [];
        if (is_array(json_decode(auth()->user()->locations)) && auth()->user()->role_id != 4 && auth()->user()->role_id != 5) {
            foreach ($locations as $location) {
                if (in_array($location->id, json_decode(auth()->user()->locations))) {
                    array_push($array, $location);
                }
            };
        } else {
            $array = $locations;
        }

        return view('Admin.System.Locations.view', [
            'data' => $array,
        ]);
    }


    public function showAddForm()
    {
//        $working = TimeWorking::where('active',1)->OrderBy('ordered','asc')->get();
        $working = TimeWorkingDaily::where('country_id', auth()->user()->current_country)
            ->where('active', 1)->OrderBy('ordered', 'asc')->whereIn('type', ['1', '3'])->get();
        $timeWorkingDaily = TimeWorkingDaily::
        where('country_id', auth()->user()->current_country)
            ->where('active', 1)->OrderBy('ordered', 'asc')->whereIn('type', ['2', '3'])->get();
        $country = Country::where('id', auth()->user()->current_country)->get();

        $locations = Locations::where('country_id', auth()->user()->current_country)->where('parent_id', 0)->get();


        return view('Admin.System.Locations.add', [
            'workings' => $working,
            'timeWorkingDaily' => $timeWorkingDaily,
            'locations' => $locations
            //'country' => $country,
        ]);
    }

    public function showEditForm($id)
    {

//        $working = TimeWorking::where('active',1)->OrderBy('ordered','asc')->get();
        //$working = TimeWorkingDaily::where('country_id',auth()->user()->current_country)->where('active',1)->OrderBy('ordered','asc')->whereIn('type',['1','3'])->get();
        $working = TimeWorkingDaily::where('country_id', $id)->where('active', 1)->OrderBy('ordered', 'asc')->whereIn('type', ['1', '3'])->get();
        $data = Locations::where('id', '=', $id)->first();

        $oldWorking = explode(',', $data->working_times);

        //$timeWorkingDaily = TimeWorkingDaily::where('country_id',auth()->user()->current_country)->where('active', 1)->OrderBy('ordered','asc')->get();
        $timeWorkingDaily = TimeWorkingDaily::where('country_id', $id)->where('active', 1)->OrderBy('ordered', 'asc')->get();
        $locationsWorkTimeDaily = LocationsWorkTime::where('location_id', $id)->where('work_time_type', 2)->get();

        $locationsWorkTime = LocationsWorkTime::where('location_id', $id)->where('work_time_type', 1)->get();

        $country = Country::where('id', auth()->user()->current_country)->get();
        $locations = Locations::where('country_id', auth()->user()->current_country)->where('parent_id', 0)->where('id', '!=', $id)->get();
        return view('Admin.System.Locations.edit', [
            'data' => $data,
            'workings' => $working,
            'old_working' => $oldWorking,
            'locationsWorkTimeDaily' => $locationsWorkTimeDaily,
            'timesWorkingDaily' => $timeWorkingDaily,
            'locationsWorkTime' => $locationsWorkTime,
            'country' => $country,
            'locations' => $locations

        ]);
    }

    public function Store(Request $request)
    {

        $this->validateRequest($request);

        //dd($request->workingTimeDaily);
        $fire[] = [
            'status' => 0,
            'price' => floatval($request->delivery_prices[0]),
            'price_after' => floatval($request->delivery_prices_after[0]),
        ];
        foreach ($request->delivery_prices as $key => $value) {
            if ($key >= 1) {
                $fire[] = [
                    'status' => floatval($request->status_price[$key]),
                    'price' => floatval($value),
                    'price_after' => floatval($request->delivery_prices_after[$key]),
                ];
                $json[] = [
                    'status' => floatval($request->status_price[$key]),
                    'price' => floatval($value),
                    'price_after' => floatval($request->delivery_prices_after[$key]),
                ];
            }

        }
        if (isset($json) && $json)
            usort($json, function ($a, $b) {
                return $a['status'] <=> $b['status'];
            });


        //json_prices
        $obj = new Locations();
        $obj->country_id = auth()->user()->current_country; //$request->country_id;
        $obj->parent_id = $request->parent_id;
        $obj->name_ar = $request->name_ar ? $request->name_ar : '';
        $obj->name_tr = $request->name_tr ? $request->name_tr : '';
        $obj->lang = $request->customerType;
        $obj->close_time = $request->close_time;
        $obj->payment_method = $request->paymentMethod;
        $obj->delivery_price = $request->delivery_prices[0];
        $obj->delivery_price_after = $request->delivery_prices_after[0];
        $obj->json_prices = !empty($json) ? json_encode($json) : '';
        if (isset($request->active)) {
            $obj->active = 1;
        } else {
            $obj->active = 0;
        }

        if (isset($request->store_status)) {
            $obj->store_status = 1;
        } else {
            $obj->store_status = 0;
        }
        if (isset($request->workingTime) or !is_null($request->workingTime)) {
            $obj->is_work_time = 1;
        }
        if (isset($request->workingTimeDaily) or !is_null($request->workingTimeDaily)) {
            $obj->is_work_time_today = 1;
        }
        if (isset($request->working) or !is_null($request->working)) {
            $obj->working_times = implode(",", $request->working);
        }
        $obj->user_id = Auth::id();
        $obj->save();


        if (isset($request->workingTime) or !is_null($request->workingTime)) {
            $working = $request->working;
//            && isset($request->price
            if (isset($request->working)) {
                $ordersNumber = $request->ordersNumber;
//                $price = $request->price;
                for ($x = 0; $x < count($working); $x++) {
                    if ($working[$x] != '' && $ordersNumber[$x] != '') {
                        $objWorkeTime = new LocationsWorkTime;
                        $objWorkeTime->location_id = $obj->id;
                        $objWorkeTime->work_time_type = 1;
                        $objWorkeTime->work_time_id = $working[$x];
                        $objWorkeTime->orders_number = $ordersNumber[$x];
//                        $objWorkeTime->price = $price[$x];
                        $objWorkeTime->price = 0;
                        $objWorkeTime->save();
                    }

                }

            }
        }

        if (isset($request->workingTimeDaily) or !is_null($request->workingTimeDaily)) {
            $working = $request->workingTimesDaily;
//            && isset($request->price
            if (isset($request->workingTimesDaily)) {
                $ordersNumber = $request->ordersNumberTimesDaily;
//                $price = $request->price;
                for ($x = 0; $x < count($working); $x++) {
                    if ($working[$x] != '' && $ordersNumber[$x] != '') {
                        $objWorkeTime = new LocationsWorkTime;
                        $objWorkeTime->location_id = $obj->id;
                        $objWorkeTime->work_time_type = 1;
                        $objWorkeTime->work_time_id = $working[$x];
                        $objWorkeTime->orders_number = $ordersNumber[$x];
//                        $objWorkeTime->price = $price[$x];
                        $objWorkeTime->price = 0;
                        $objWorkeTime->save();
                    }

                }

            }
        }


        LocationData::insert([
            ['lat' => 41.08945543672987, 'lng' => 28.801087703582766, 'location_id' => $obj->id],
            ['lat' => 41.077939741691004, 'lng' => 28.830270137664797, 'location_id' => $obj->id],
            ['lat' => 41.0894554367299, 'lng' => 28.834390010711672, 'location_id' => $obj->id],
            ['lat' => 41.10076744709626, 'lng' => 28.8057225607605, 'location_id' => $obj->id],
            ['lat' => 41.08916051745174, 'lng' => 28.80100187289429, 'location_id' => $obj->id],
        ]);

        $this->FCM->ChangeLocation($fire, $obj->id);

        return redirect()->route('system.locations.view')->with('success', 'تمت عملية الاضافة بنجاح');
    }

    public function Update(Request $request, $id)
    {
        Validator::extend('greater_than', function ($attribute, $value, $parameters) {

            $other = $request->get($parameters[0]);

            if ($other == null) {
                return 1;
            } else {
                return isset($other) and (intval($value) > intval($other) or intval($value) == -1);


            }

        });


        $this->validate($request, [
//            'name_ar' => 'required',
//            'name_tr' => 'required',
            'close_time' => 'required',
            'working' => 'nullable',
            //'country_id' => 'required',

//          'delivery_price' =>'required|greater_than:delivery_price_after',
            'delivery_prices.*' => 'required|greater_than:delivery_prices_after',
            'status_price.*' => 'required',
        ], [
            'country_id.required' => 'يرجى اختيار الدولة',
            'name_ar.required' => 'يرجى ادخال الاسم بالعربية',
            'name_tr.required' => 'يرجى ادخال الاسم بالتركية',
            'working.required' => 'يرجى اختيار أوقات التوصيل',
            'delivery_price.required' => 'يرجى ادخال سعر التوصيل ',
            'delivery_price.greater_than' => 'يرجى ادخال سعر التوصيل اكبر من سعر التوصيل بعد الخصم',
            'delivery_prices.required' => 'يرجى ادخال سعر التوصيل ',
            'delivery_prices.greater_than' => 'يرجى ادخال سعر التوصيل اكبر من سعر التوصيل بعد الخصم',

        ]);

        $json = [];
        $fire[] = [
            'status' => 0,
            'price' => floatval($request->delivery_prices[0]),
            'price_after' => floatval($request->delivery_prices_after[0]),
        ];
        foreach ($request->delivery_prices as $key => $value) {
            if ($key >= 1) {
                $fire[] = [
                    'status' => floatval($request->status_price[$key]),
                    'price' => floatval($value),
                    'price_after' => floatval($request->delivery_prices_after[$key]),
                ];
                $json[] = [
                    'status' => floatval($request->status_price[$key]),
                    'price' => floatval($value),
                    'price_after' => floatval($request->delivery_prices_after[$key]),
                ];
            }

        }
        usort($json, function ($a, $b) {
            return $a['status'] <=> $b['status'];
        });

//        usort($fire, function($a, $b) {
//            return $a['status'] <=> $b['status'];
//        });

        //return $fire;


        $obj = Locations::find($id);
        $obj->country_id = auth()->user()->current_country; //$request->country_id;
        $obj->parent_id = $request->parent_id;
        $obj->name_ar = $request->name_ar ? $request->name_ar : '';
        $obj->name_tr = $request->name_tr ? $request->name_tr : '';
        $obj->close_time = $request->close_time;
        $obj->lang = $request->customerType;
        $obj->payment_method = $request->paymentMethod;
        $obj->delivery_price = $request->delivery_prices[0];
        $obj->delivery_price_after = $request->delivery_prices_after[0];
        $obj->json_prices = json_encode($json);
        if (isset($request->active)) {
            $obj->active = 1;
        } else {
            $obj->active = 0;
        }
        if (isset($request->store_status)) {
            $obj->store_status = 1;
        } else {
            $obj->store_status = 0;
        }
        if (isset($request->workingTime) or !is_null($request->workingTime)) {
            $obj->is_work_time = 1;
        } else {
            $obj->is_work_time = 0;
        }
        if (isset($request->workingTimeDaily) or !is_null($request->workingTimeDaily)) {
            $obj->is_work_time_today = 1;
        } else {
            $obj->is_work_time_today = 0;
        }
//        $obj->working_times = implode(",",$request->working);
        $obj->save();
        LocationsWorkTime::where('location_id', $id)->delete();
        if (isset($request->workingTime) or !is_null($request->workingTime)) {

            $working = $request->working;
//            && isset($request->price)
            if (isset($request->working)) {
                $ordersNumber = $request->ordersNumber;
//                $price = $request->price;
                for ($x = 0; $x < count($working); $x++) {
//                    && $price[$x] != ''
                    if ($working[$x] != '' && $ordersNumber[$x] != '') {
                        $objWorkeTime = new LocationsWorkTime;
                        $objWorkeTime->location_id = $obj->id;
                        $objWorkeTime->work_time_type = 1;
                        $objWorkeTime->work_time_id = $working[$x];
                        $objWorkeTime->orders_number = $ordersNumber[$x];
//                        $objWorkeTime->price = $price[$x];
                        $objWorkeTime->price = 0;
                        $objWorkeTime->save();
                    }

                }

            }
        }

        if (isset($request->workingTimeDaily) or !is_null($request->workingTimeDaily)) {
//            && isset($request->priceTimesDaily)
            if (isset($request->workingTimesDaily)) {
                $ordersNumberTimesDaily = $request->ordersNumberTimesDaily;
                $workingTimesDaily = $request->workingTimesDaily;
//                $priceTimesDaily = $request->priceTimesDaily;
                for ($x = 0; $x < count($workingTimesDaily); $x++) {
//                    && $priceTimesDaily[$x] != ''
                    if ($ordersNumberTimesDaily[$x] != '' && $workingTimesDaily[$x] != '') {
                        $objWorkeTime = new LocationsWorkTime;
                        $objWorkeTime->location_id = $obj->id;
                        $objWorkeTime->work_time_type = 2;
                        $objWorkeTime->work_time_id = $workingTimesDaily[$x];
                        $objWorkeTime->orders_number = $ordersNumberTimesDaily[$x];
//                        $objWorkeTime->price = $priceTimesDaily[$x];
                        $objWorkeTime->price = 0;
                        $objWorkeTime->save();
                    }
                }

            }
        }

        $this->FCM->ChangeLocation($fire, $obj->id);

        return redirect()->route('system.locations.view')->with('success', 'تمت عملية التعديل بنجاح');

    }

    public function activation(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:units,id',
            'active' => 'required',
        ]);
        if ($request->active == 1) {
            $obj = Locations::find($request->id);
            $obj->active = 0;
            $obj->save();
            return 0;
        } else {
            $obj = Locations::find($request->id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }
    }

    public function delete(Request $request)
    {

        $this->validate($request, [
            'id' => 'required|exists:locations,id',
        ]);

        Locations::where('id', '=', $request->id)->delete();
        LocationData::where('location_id', '=', $request->id)->delete();

        $this->FCM->ChangeLocation(null, $request->id, 1);
    }

//////////////////// Location Data //////////////////////////
    public function EditLocations($type)
    {
        $locations = LocationData::where('location_id', $type)->get();
        return view('Admin.System..Locations.manage', [
            'locations' => $locations,
            'type' => $type,
        ]);
    }

    public function UpdateLocations(Request $request, $type)
    {
        LocationData::where('location_id', $type)->delete();
        foreach ($request->lats as $lat) {
            $lats = explode(',', $lat);
            $obj = new LocationData();
            $obj->lat = current($lats);
            $obj->lng = end($lats);
            $obj->location_id = $type;
            $obj->save();
        }
        return 1;
    }

    public function resetLocationsCustomers()
    {
        $customerAddresses = CustomerAddresses::all();
//        dd($customerAddresses);
        foreach ($customerAddresses as $customerAddres) {
            if ($customerAddres->latitude && $customerAddres->longitude && $this->GetArea($customerAddres->latitude, $customerAddres->longitude) != 0) {
//                return $this->GetArea($dataCustomerLocationHome->latitude, $dataCustomerLocationHome->longitude);
                $loc_id = $this->GetArea($customerAddres->latitude, $customerAddres->longitude);
                $customerAddres->location_id = $loc_id;
                $customerAddres->save();
            }

        }
        echo "done";


    }

    public function GetArea($lat, $lng)
    {
        $locations = Locations::where('active', 1)->pluck('id');
        $a = LocationData::whereIn('location_id', $locations)->get();
        $as = $a->pluck('location_id')->toArray();
        $collection = collect($as);
        $unique = $collection->unique();
        $unique->values()->all();
        $types = $unique->values()->all();
        //64.698983, 15.930053 | 41.13113153901535, 28.781276531517506
        //41.112149762176585, 28.78106484564853
        $longitude_x = $lat; //43.735615495804396; //64.698983;  // x-coordinate of the point to test
        $latitude_y = $lng;//28.68001844734; //15.930053;
        $res = 0;
        foreach ($types as $t) {
            $vertices_x = $a->where('location_id', $t)->pluck('lat')->toArray(); // x-coordinates of the vertices of the polygon
            $vertices_y = $a->where('location_id', $t)->pluck('lng')->toArray(); // y-coordinates of the vertices of the polygon
            $points_polygon = count($vertices_x) - 1;  // number vertices - zero-based array
            // y-coordinate of the point to test
            if ($this->is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)) {
                $res = $t;
                break;
            }
        }

        return $res;

    }

    function is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)
    {
        $i = $j = $c = 0;
        for ($i = 0, $j = $points_polygon; $i < $points_polygon; $j = $i++) {
            if ((($vertices_y[$i] >= $latitude_y != ($vertices_y[$j] >= $latitude_y)) &&
                ($longitude_x <= ($vertices_x[$j] - $vertices_x[$i]) * ($latitude_y - $vertices_y[$i]) / ($vertices_y[$j] - $vertices_y[$i]) + $vertices_x[$i])))
                $c = !$c;
        }
        return $c;
    }

}
