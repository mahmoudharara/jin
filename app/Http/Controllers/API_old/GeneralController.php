<?php

namespace App\Http\Controllers\API;


use App\CustomerAddresses;
use App\Providers\GoogleProviders;
use App\Http\Resources\CountryResource;
use App\TimeWorking;
use App\Country;
use App\Contacts;
use App\AppsModel;
use App\Orders;
use App\TimeWorkingDaily;
use App\LocationsWorkTime;
use App\PazarLocations;
use App\LocationData;
use App\Locations;
use App\Items;
use App\Customer;
use App\Places;
use App\AppConfig;
use App\CountryPlaces;
use Carbon\Carbon;
use function foo\func;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Validator;
use Illuminate\Http\Request;


class GeneralController extends APIController
{
    //
    private $google;

    public function __construct()
    {
        $this->middleware('APILanguage');
        //$this->middleware('API');
        $this->google = new GoogleProviders();
        $this->middleware('API', ['except' => ['PazarSystem', 'getAllAndroid', 'getAllItemName', 'splashWithoutAuth', 'usagePolicy']]);

    }

    public function splashWithoutAuth(Request $request)
    {
        $app = AppsModel::where('code', $request->code)->first();
        if ($app) {
            $country = Country::where('app_id', $app->id)->
                with(array('appConfig' => function($query){
                    $query->select('country_id','fb','tw','yt','wt');
                }  ))->get(['id', 'intro_state', 'p_currency', 's_currency', 'p_lang', 's_lang', 'short_name']);
            return $this->successResponse('Fetched Successfully', $country);
        } else {
            return $this->failedResponse('Error app not found');
        }
    }

    public function splashWithAuth(Request $request)
    {
        $device_token = $request->header('Device-Token');
        $version_name = $request->version_name;
        $country_id = $request->country_id;

        $customer = Customer::find($request->authData['id']);
        $country = Country::where('id', $customer->country_id)->
        with(array('appConfig'=>function($query){
            $query->select('country_id','fb','tw','yt','wt');
        }))->first();
        if ($device_token) {
            $customer->device_token = $device_token;
            if ($version_name) {
                $customer->version_name = $version_name;
            }
            $customer->save();
        }
        $data['is_show'] = $customer->is_show;
        $data['p_currency'] = $country->p_currency;
        $data['s_currency'] = $country->s_currency;
        $data['p_lang'] = $country->p_lang;
        $data['s_lang'] = $country->s_lang;
        $data['appConfig'] = $country->appConfig;
        $data['country_id'] = $customer->country_id;
        $data['short_name'] = $country->short_name;
        $data['active'] = $customer->active;

        return $this->successResponse('Fetched Successfully', $data);
    }

    public function contacts(Request $request)
    {

        $token = $request->header('Access-token');

        try {

            $rules = [
                'body' => 'required_without:title',
                'image' => 'nullable|mimes:jpeg,png,jpg,JPG,PNG,JPEG'
            ];


            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }
            $customer = Customer::where('access_token', $token)->first();

            $request['customer_id'] = $customer->id;
            $request['customer_data'] = json_encode($customer);
            Contacts::create($request->all());


            try {
                $client = new Client();
                $client->request('POST', 'https://api.telegram.org/bot949902331:AAExkwNPSPNw4VLG8moUpC5wzfobeIGBnx4/sendMessage', [
                    'form_params' => [
                        'text' => urldecode(
                            "العملية :رسالة جديدة من زبون  " . "\n" .
                            "العنوان :" . $request->title . "\n" .
                            "نص الرسالة :" . $request->body . "\n" .
                            "الزبون:" . $customer['first_name'] . " " . $customer['last_name'] . "\n"
                        ),
                        'chat_id' => '-197236584'
                    ]
                ]);
            } catch (\Exception $exception) {
            }
//            try {
//                $user = User::all();
//
//                $body_ar = 'رسالة جديدة ' . $customer->first_name . ' ' . $customer->last_name . ' بتاريخ ' . date('Y-m-d');
//                $body_tr = 'Yeni bir sipariş no ' . $contacts->id . ' verildi ' . date('Y-m-d');
//                Notification::send($user, new NewCustomer(null, [
//                    'title_ar' => $body_ar,
//                    'title_tr' => $body_tr,
//                    'type' => 2,
//                    'id' => $contacts->id
//                ]));
//                $notify_data = [
//                    'title_ar' => $body_ar,
//                    'title_tr' => $body_tr,
//                    'id' => $contacts->id,
//                    'type' => 2
//                ];
//
//                $notify = new CustomerNotification();
//                $notify->customer_id = $contacts->customer_id;
//                $notify->data = json_encode($notify_data);
//                $notify->save();
//
//                $this->Pusher->Push($notify);
//
//                CustomerNotification::where('id', $notify->id)->delete();
//            } catch (Exception $e) {
//                file_put_contents(public_path("/aaaff.txt"), json_encode($e->getMessage()), FILE_APPEND);
//            }
//
//

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
        return $this->createResponse('Contact Added Successfully', []);


    }

    public function usagePolicy(Request $request)
    {

        $language = $request->header('Accept-Language');
        $country_id = $request->country_id;

        $data = DB::table('app_config')->where('country_id', $country_id)->select('details_' . $language . ' as details')->first();

        return $this->successResponse('Fetched Successfully', $data);


    }

    public function getAllItemName(Request $request)
    {

        $location_id = $request->location_id;
        $language = $request->header('Accept-Language');
        $country = Country::where('id', $request->country_id)->first();
        if ($country['p_lang'] == $language) {
            $language = 'ar';
        } else {
            $language = 'tr';
        }

        $items = Items::
        where('country_id', $request->country_id)->
        where('active', 1)->whereHas('category', function ($q) {
            $q->where('active', 1);
        })->select('items.name_' . $language . ' as name');

        if (isset($location_id) && $location_id != 0 && $location_id != null) {
            $items = $items->whereHas('ItemsPrice', function ($q) use ($location_id) {
                $location = CustomerAddresses::find($location_id);
                $locationArea = Locations::where('id', $location['location_id'])->first();
                $q->where('location_id', $locationArea->id);


            });
        }
        $items = $items->get();
        if (count($items)) {
            return response(['code' => 200, 'message' => 'sucsses', 'data' => $items->makeHidden(['fav_status'])], 200);
        } else {
            return response(['code' => 301, 'message' => 'error', 'data' => null], 301);
        }

    }

    public function locations(Request $request)
    {

        //try{
        $language = $request->header('Accept-Language');
        $country = Country::where('id', $request->country_id)->first();

        $data = Locations::select('id', 'name_ar', 'name_tr')
            ->with(['location_data'])
            ->where('active', 1)
                ->where('country_id',$request->country_id);
//                ->get();
        if ($country['p_lang'] == $language) {
            $data = $data->whereIn('lang', [1, 0]);

        } else {
            $data = $data->whereIn('lang', [2, 0]);
        }

        $data = $data->get();

        /*} catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }*/

        return $this->successResponse('Fetched Successfully', $data);
    }


    public function getTimeType(Request $request, $location_id)
    {
        $langs = $request->header('Accept-Language');
        $data['dailayStatus'] = 0;
        $data['tomorrowStatus'] = 0;
        $data['dateTomorrow'] = $this->getDate(Carbon::now()->addDay());
        $data['dateDailay'] = $this->getDate(Carbon::now());
        $location_data = CustomerAddresses::where('id', $location_id)->with('location')->first();

        if ($location_data) {
            $data['dailayActive'] = (string)$location_data['location']['is_work_time_today'];
            $locations = LocationsWorkTime::where('location_id', $location_data['location_id'])
//                ->where('work_time_type', 2)
                ->pluck('work_time_id')->toArray();

            $dataTimeWorkingDaily = TimeWorkingDaily::where('active', 1)->whereIn('type', ['2', '3'])
                ->whereIn('id', $locations)
                ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();

            $dataTimeWorkingTommorw = TimeWorkingDaily::where('active', 1)->whereIn('type', ['1', '3'])
                ->whereIn('id', $locations)
                ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();

            if (count($dataTimeWorkingDaily)) {
                $dataSetDataWorkingTimeDayily = $this->SetDataWorkingTimeDayilyCount($dataTimeWorkingDaily, $location_data['location_id'], 2);

                if (count($dataSetDataWorkingTimeDayily) != 0) {
                    $data['dailayStatus'] = 1;
                }


            }
            if (count($dataTimeWorkingTommorw)) {
                $dataSetDataWorkingTimeDayilyCount = $this->SetDataWorkingTimeDayilyCount($dataTimeWorkingTommorw, $location_data['location_id'], 1);
                if (count($dataSetDataWorkingTimeDayilyCount) != 0) {
                    $data['tomorrowStatus'] = 1;
                }


            }


            $data['dailayActiveDate'] = $this->getDayWithDate(Carbon::now(), $langs);

            $data['tomorrowActive'] = (string)$location_data['location']['is_work_time'];

            $data['statusMessage'] = "عذرا , لا يوجد اوقات متاحة حاليا";
            $data['tomorrowActiveDate'] = $this->getDayWithDate(Carbon::now()->addDay(), $langs);

            return $this->successResponse('Fetched Successfully', $data);
        } else {
            $data['dailayActive'] = (string)0;
            $data['tomorrowActive'] = (string)0;
            return $this->successResponse('Fetched Successfully', $data);
        }

    }

    public function workingTimeNew(Request $request, $address_id, $type)
    {

//        $customer_id = $request->authData['id'];


        try {
            $customer_location = CustomerAddresses::where('id', $address_id)
                ->where('latitude', '!=', "")
                ->where('longitude', '!=', "")
//                ->where('customer_id', $customer_id)
                ->first();
            if ($type == 1) {
                $locations = LocationsWorkTime::where('location_id', $customer_location['location_id'])
                    ->where('work_time_type', 1)
                    ->pluck('work_time_id')->toArray();


                $data = TimeWorkingDaily::where('active', 1)->whereIn('type', ['1', '3'])
                    ->whereIn('id', $locations)
                    ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();

                $data = $this->SetDataWorkingTimeNew($data, $customer_location['location_id'], $request->header('Accept-Language'));
            } else {
                $locations = LocationsWorkTime::where('location_id', $customer_location['location_id'])
                    ->where('work_time_type', 2)
                    ->pluck('work_time_id')->toArray();

                $data = TimeWorkingDaily::where('active', 1)->whereIn('type', ['2', '3'])
                    ->whereIn('id', $locations)
                    ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();
                $data = $this->SetDataWorkingTimeDayily($data, $customer_location['location_id'], $request->header('Accept-Language'));
            }

            $loc = DB::table('locations')
                ->where('id', $customer_location['location_id'])
                ->first();


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
        if (count($data) == 0) {
            $dataRes['times'] = null;
        } else {
            $dataRes['times'] = $data;
        }
        $dataRes['payment_method'] = (string)$loc->payment_method;
        $array = [
            "code" => 200,
            "message" => 'Fetched Successfully',
            "data" => $dataRes,
            "payment_method" => (string)$loc->payment_method,
        ];
        return response()->json($array, 200);


    }

    public function workingTimeNewByOrder(Request $request, $order_id)
    {

        try {
            $order = Orders::where('id', $order_id)->first();
            //return response()->json($order->location_id,200);
            $customer_location = CustomerAddresses::where('id', $order->location_id)->first();
            if ((Carbon::now()->format('d/m/Y') == Carbon::parse($order['order_date'])->format('d/m/Y'))) {
                $order['order_type'] = 2;
            }
            if ($order['order_type'] == 1) {
                $locations = LocationsWorkTime::where('location_id', $customer_location['location_id'])
                    ->where('work_time_type', 1)
                    ->pluck('work_time_id')->toArray();


                $data = TimeWorkingDaily::where('active', 1)
                    ->whereIn('id', $locations)
                    ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();

                $data = $this->SetDataWorkingTimeNew($data, $customer_location['location_id'], $request->header('Accept-Language'));
            } else {
                $locations = LocationsWorkTime::where('location_id', $customer_location['location_id'])
                    ->where('work_time_type', 2)
                    ->pluck('work_time_id')->toArray();
                $data = TimeWorkingDaily::where('active', 1)
                    ->whereIn('id', $locations)
                    ->select('id', 'time_from', 'time_to')->where('time_from', '>', Carbon::now()->format('H:i'))->OrderBy('ordered', 'asc')->get();
                $data = $this->SetDataWorkingTimeDayily($data, $customer_location['location_id'], $request->header('Accept-Language'));
            }


//            $times = Locations::where('id', $location->location_id)->first();
//            //return response()->json($times->working_times,200);
//            $data = TimeWorking::where('active', 1)
//                ->whereIn('id', explode(',', $times->working_times))->select('id', 'time_from', 'time_to')->get();
            foreach ($data as $dd) {
                $now['order_times'][] = [
                    'id' => $dd['id'],
                    'time' => $dd['time'],
                    'active' => $dd['active'],
                    'status' => $dd['id'] == $order->order_time_id ? 1 : 0,
                    'is_selected' => $dd['id'] == $order->order_time_id ? 1 : 0,
                ];
            }
//
            if (!isset($now['order_times'])) $now['order_times'] = null;


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $now);
    }

    public function workingTimeByOrder(Request $request, $order_id)
    {
        $order = Orders::where('id', $order_id)->first();
        try {
            $customer_location = CustomerAddresses::where('id', $order->location_id)
                ->where('latitude', '!=', "")
                ->where('longitude', '!=', "")
//                ->where('customer_id', $customer_id)
                ->first();
            if ((Carbon::now()->format('d/m/Y') == Carbon::parse($order['order_date'])->format('d/m/Y'))) {
                $order->order_type = 2;
            }
            if ($order->order_type == 1) {
                $locations = LocationsWorkTime::where('location_id', $customer_location['location_id'])
                    ->where('work_time_type', 1)
                    ->pluck('work_time_id')->toArray();


//                $data = TimeWorking::where('active', 1)
//                    ->whereIn('id', $locations)
//                    ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();
                $data = TimeWorkingDaily::where('active', 1)->whereIn('type', ['1', '3'])
                    ->whereIn('id', $locations)
                    ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();
                $data = $this->SetDataWorkingTimeNew($data, $customer_location['location_id'], $request->header('Accept-Language'));
            } else {
                $locations = LocationsWorkTime::where('location_id', $customer_location['location_id'])
                    ->where('work_time_type', 2)
                    ->pluck('work_time_id')->toArray();
                $data = TimeWorkingDaily::where('active', 1)->whereIn('type', ['2', '3'])
                    ->whereIn('id', $locations)
                    ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();
                $data = $this->SetDataWorkingTimeDayily($data, $customer_location['location_id'], $request->header('Accept-Language'));
            }

            foreach ($data as $dd) {
                $now['order_times'][] = [
                    'id' => $dd['id'],
                    'time' => $dd['time'],
                    'active' => $dd['active'],
                    'status' => $dd['status'],
                    'is_selected' => $dd['id'] == $order->order_time_id ? 1 : 0,
                ];
            }
//
            if (!isset($now['order_times'])) $now['order_times'] = null;
            $now['payment_method'] = $order['payment'];


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $now);
    }


    public function isShow(Request $request)
    {
        $accessToken = $request->header('Access-token');

        $version_name = $request->version_name;

        if (!$accessToken) {
            return response(['code' => 402, 'message' => 'Unauthorized.'], 401);

        } else {
            $customer = Customer::where('access_token', $accessToken)->first();
            if ($customer) {

                return $this->successResponse('Fetched Successfully', ['is_show' => 1]);

            } else {
                return response(['code' => 202, 'message' => 'user not found.'], 401);
            }


        }
    }


    public function places_index(Request $request){
        $langs = $request->header('Accept-Language');
        $country_id = $request->country_id;

        $ids = CountryPlaces::where('country_id',$request->authData['country_id'])->pluck('place_id');
        if($langs == 'ar'){
            $select = ['id','name_ar as name'];
        }else{
            $select = ['id','name_tr as name'];
        }

        $data = Places::whereIn('id',$ids)->select($select)->get();

        return $this->successResponse('Fetched Successfully', $data);
    }


}
