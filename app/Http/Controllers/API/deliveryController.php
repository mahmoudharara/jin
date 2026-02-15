<?php

namespace App\Http\Controllers\API;

use App\Country;
use App\AppsModel;
use App\DeliveryTeam;
use App\CustomerPlaces;
use App\Contacts;
use App\CountryPlaces;
use App\OrderItems;
use App\RequestsToUupdateAddresses;
use App\OrdersTransaction;
use App\Places;

use App\CustomerAddresses;
use App\CustomerFavorite;
use App\CustomerNotification;
use App\Locations;
use App\LocationsWorkTime;
use App\TimeWorkingDaily;
use App\Items;
use App\LocationData;
use App\Notifications\NewCustomer;
use App\Orders;
use App\Providers\FCMServiceProvider;
use App\Providers\SMSServiceProvider;
use App\Providers\PusherServiceProvider;
use App\Repositories\Category\ICategoryRepository;
use App\Sliders;
use App\Http\Resources\ItemCollection;
use App\User;
use Carbon\Carbon;
use Google\Cloud\Storage\Notification;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class deliveryController extends APIController
{
    //
    private $error_code = 400;
    private $FCM, $SMS, $Pusher;

    public function __construct()
    {
        date_default_timezone_set('Europe/Istanbul');
        $this->FCM = new FCMServiceProvider();
        $this->SMS = new SMSServiceProvider();
        $this->Pusher = new PusherServiceProvider();
        $this->middleware('APILanguage');
        $this->middleware('DeliveryAPI', ['only' => [
            'orders',
            'updateDeliveryStatus',
            'fetchedUpdate',
            'incompleteItems',
            'addUpdateLocation',
            'NewPazarLocations',
            'AddInvoiceOrders',
            'AddInvoiceOrders',
            'DeliveryAmount',
            'order',
          'updateLocation'

        ]]);

    }


    public function Login(Request $request)
    {


        $langs = $request->header('Accept-Language');
        try {
            //validation rules
            $rules = [
                'mobile' => 'required|exists:delivery_team,mobile',
                'device_token' => 'required',
                'password' => 'required',
            ];

            $messsages = [
                'mobile.required' => trans('api_errors.mobile_required'), //'الرجاء ادخال رقم الجوال',
                'device_token.required' => trans('api_errors.device_token_required'),
                'password.required' => 'الرجاء ادخال كلمة المرور',
                'mobile.exists' => 'رقم الجوال غير صحيح',
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $deliveryTeam = DeliveryTeam::where('mobile', $request->mobile)->first();


            if ($deliveryTeam['password'] == $request->password) {
                $deliveryTeam->device_token = $request->device_token;
                $deliveryTeam->save();
                unset($deliveryTeam['password']);
                unset($deliveryTeam['deleted_at']);
                if($deliveryTeam['type'] == 1){
                    $deliveryTeam['type'] =  trans('panel.all');
                }elseif($deliveryTeam['type'] == 2){
                    $deliveryTeam['type'] = trans('panel.delivery');
                }elseif($deliveryTeam['type'] == 3){
                    $deliveryTeam['type'] = trans('panel.maker');
                }

                $country = Country::find($deliveryTeam['country_id']);

                if($country){

                    $deliveryTeam['apps_langs'] = [
                      'p_lang' => $country->p_lang,
                      's_lang' => $country->s_lang,
                        'p_currency' => $country->p_currency,
                        's_currency' => $country->s_currency,

                    ];
//                    $deliveryTeam['apps_currency'] = [
//                        'p_currency' => $country->p_currency,
//                        's_currency' => $country->s_currency,
//
//                    ];

                    $app_data = AppsModel::find($country->app_id);

                    if($app_data){
                        $deliveryTeam['apps_logo'] = $app_data->image;
                    }
                }



                return $this->successResponse('نجحت العملية  ', $deliveryTeam);
            } else {
                $errorArray[] = [
                    'filed' => 'password',
                    'message' => 'كلمة المرور المدخلة خطا  '
                ];
                $array = [
                    "code" => 400,
                    "message" => 'كلمة المرور المدخلة خطا  ',
                    "errors" => $errorArray
                ];
                return response()->json($array, OK);
            }


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }


//        return $this->createResponse('Login Successfully', ['customer_data' => $obj]);

    }

    public function orders(Request $request, $type)
    {

        $langs = $request->header('Accept-Language');


        if ($langs == 'ar') {
            $name = 'name_ar';
            $unit = 'unit_name_ar';
        } else {
            $name = 'name_tr';
            $unit = 'unit_name_tr';
        }
        try {

            $data = Orders::with(['location_data', 'time_data', 'Items_data'=> function($q){
                return $q->with('Items')->get();
            }, 'customer_data'])
                ->where(function ($q) use ($request){
                    $q->where('delivery_id', $request->authData['id'])->orWhere('maker_id', $request->authData['id']);
                })
                ->whereIn('order_date', [Carbon::now()->format('Y-m-d'), Carbon::now()->addDay()->format('Y-m-d')]);

            if ($type == '1') {
                $data = $data->where('delivery_status', '!=', 3);

            } else {
                $data = $data->where('delivery_status', 3);

            }

            $data = $data->orderby('id', 'desc')->get();
            $now = [];
            //$dataPaging = $this->extractPagination($data,'orders');
            foreach ($data as $item) {
                $aa = [];
                foreach ($item['items_data'] as $dd) {
//                    $itemData =DB::table('items')->where('id', $dd['item_id'])->first();
                    $aa[] = [
                        'id' => $dd['id'],
                        'item_id' => $dd['item_id'],
                        'image' => json_decode($dd['data'])->image,
                        'name' => json_decode($dd['data'])->$name,
                        'quantity' => $dd['quantity'],
                        'total_price' => number_format(floatval($dd['total_price']), 2, '.', ''),
                        'unit' =>  json_decode($dd['data'])->$unit ?? " ",
                        'barcode' => json_decode($dd['data'])->barcode ?? " ",
                        'is_fetched' => $dd['is_fetched'],
                        'category_id' => $dd['Items']->category_id
                    ];
                }

                usort($aa, function($a, $b) {
                    return $a['category_id'] <=> $b['category_id'];
                });

                if (isset(json_decode($item->data)->time->time_from)) {
                    if ($langs == 'ar') {
                        if (date('A', strtotime(json_decode($item['data'])->time->time_to)) == 'AM' || date('A', strtotime(json_decode($item['data'])->time->time_to)) == "am") {
                            $tt = 'صباحاً';
                        } else {
                            $tt = 'مساءً';
                        }
                    } else {
                        if (date('A', strtotime(json_decode($item['data'])->time->time_to)) == 'AM' || date('A', strtotime(json_decode($item['data'])->time->time_to)) == "am") {
                            $tt = 'Sabah';
                        } else {
                           $tt = 'Akşam';

                        }
                    }
                    $itemTime = date('h', strtotime(json_decode($item['data'])->time->time_to)) . "-" . date('h', strtotime(json_decode($item['data'])->time->time_from)) . ' ' . $tt;
                } else {
                    $itemTime = '';
                }

                $ttype = 0;
                if($item->delivery_id == $request->authData['id'] and $item->maker_id == $request->authData['id']){
                    $ttype = 3;

                }elseif($item->delivery_id == $request->authData['id']){
                  $ttype = 1;
                } elseif ($item->maker_id == $request->authData['id']){
                    $ttype = 2;
                }



                $now['orders'][] = [
                    'id' => $item['id'],
                    'order_type' => $item['order_type'],
                    'total' => $item['total'],
//                    'date' => $item['order_date'],
                    'date' => $this->getDayWithDate($item['order_date'], $langs),
                    'payment' => $item['payment'],
                    'delivery_status' => $item['delivery_status'],
                    'delivery_price' => $item['delivery_price'] - $item['delivery_price_discount'],
                    'totalAfterDelivery' => number_format(floatval($item['total'] + ($item['delivery_price'] - $item['delivery_price_discount'])),2,'.',''),
                    'discount' => number_format(floatval($item['discount']), 2, '.', ''),
//                    'location' => $location,
                    'location' => $item['location_data'],
                    'time' => $itemTime,
                    'items_data' => $aa,
                    'note' => $item['note'],
                    'noteFlag' => $item['note'] ? 1 : 0,
                    'customerMobile' => $item['customer_data']['mobile'],
                    'customerName' => $item['customer_data']['first_name'] . ' ' . $item['customer_data']['last_name'],
                    //'payment_type' => $item['payment'] == 1 ? trans('panel.creditCard') : trans('panel.creditCard')

                        //'cash' : 'creditCard'

                    // customer Wallet

                    'type' => $ttype,
                    'locations' => CustomerPlaces::where('customer_id',$item['customer_id'])
                        ->where('address_id',$item['location_id'])
                        ->get()

                ];


            }
            if (count($data)) {
                $idArea = $this->GetLocationName($data[0]->location_data->latitude, $data[0]->location_data->longitude);
                if ($idArea) {
                    $area = Locations::find($idArea);
                    $now['payment_method'] = $area['payment_method'];
                } else {
                    $now['payment_method'] = 0;
                }
            }


            if (!isset($now['orders'])) $now['orders'] = null;


            //$now['pagination'] = $dataPaging['pagination'];


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $now);
    }

    public function order(Request $request,$id)
    {

        $langs = $request->header('Accept-Language');


        if ($langs == 'ar') {
            $name = 'name_ar';
            $unit = 'unit_name_ar';
        } else {
            $name = 'name_tr';
            $unit = 'unit_name_tr';
        }
        try {

            $item = Orders::with(['Items_data' => function($q){
                return $q->with('Items')->get();
            }])->find($id);





            $now = [];
            //$dataPaging = $this->extractPagination($data,'orders');

            $aa = [];
            foreach ($item->items_data as $dd) {
//                    $itemData =DB::table('items')->where('id', $dd['item_id'])->first();
                $aa[] = [
                    'id' => $dd['id'],
                    'item_id' => $dd['item_id'],
                    'image' => json_decode($dd['data'])->image,
                    'name' => json_decode($dd['data'])->$name,
                    'quantity' => $dd['quantity'],
                    'total_price' => number_format(floatval($dd['total_price']), 2, '.', ''),
                    'unit' =>  json_decode($dd['data'])->$unit ?? " ",
                    'barcode' => json_decode($dd['data'])->barcode ?? " ",
                    'is_fetched' => $dd['is_fetched'],
                    'category_id' => $dd['Items']->category_id
                ];
            }

            usort($aa, function($a, $b) {
                return $a['category_id'] <=> $b['category_id'];
            });

      } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $aa);
    }

    public function updateDeliveryStatus(Request $request)
    {
        $order = Orders::where(function ($q) use ($request){
            $q->where('delivery_id', $request->authData['id'])->orWhere('maker_id', $request->authData['id']);
        })->where('id', $request->order_id)->first();
        if (!$order) {
            $errorArray[] = [
                'filed' => 'id',
                'message' => 'رقم الطلب غير مسجل للموصل   '
            ];
            $array = [
                "code" => 400,
                "message" => 'رقم الطلب غير مسجل للموصل   ',
                "errors" => $errorArray
            ];
            return response()->json($array, OK);
        }
        $order->delivery_status = $request->state;
        $order->save();

        $data['state'] = $request->state;


        $this->FCM->updateStateOrder($request->order_id, intval($request->state));
        return $this->successResponse('UpdateDone', []);
    }

    public function fetchedUpdate(Request $request)
    {
        $orderData = OrderItems::find($request->id);

        if ($orderData) {
            $orderData->is_fetched = $request->is_fetched; //1 =>fetched 2=>unfetched
            $orderData->save();
            return $this->successResponse('UpdateDone', ['is_fetched' => $orderData->is_fetched]);
        } else {
            $error[] = [
                'filed' => 'الطلب',
                'message' => "الصنف غير موجود"
            ];
            return $this->generalResponse($this->error_code, " الصنف غير موجود في هذا الطلب", null, $error);
        }


    }
//     public function getLocationsOnline(Request $request){
//         $data = Orders::with(['location_data'])
//             ->where('delivery_id', $request->authData['id'])->get();
//     }

    public function incompleteItems(Request $request)
    {
//        $data = Orders:: with(array('Items_data' => function ($query) {
//            $query->where('is_fetched',2);
//        })) ->where('delivery_id', $request->authData['id'])->where('delivery_status', '!=', 3)->whereDate('order_date', Carbon::now())->get();
        $array = [];
        $orderIds = Orders::where(function ($q) use ($request){
            $q->where('delivery_id', $request->authData['id'])->orWhere('maker_id', $request->authData['id']);
        })->where('delivery_status', '!=', 3)->whereDate('order_date', Carbon::now())->pluck('id');
        $data = OrderItems::whereIn('order_id', $orderIds)->with('Items')->where('is_fetched', 2)
            ->selectRaw("quantity ,item_id,order_id ")
            ->get()->groupBy('item_id');
        foreach ($data as $key => $value) {

            $obj['item_id'] = $value[0]['items']->id;
            $obj['item_name'] = $value[0]['items']->name_ar;
            $obj['unit_name'] = $value[0]['items']->unit_name_ar;
            $obj['price'] = $value[0]['items']->price;
            $obj['barcode'] = $value[0]['items']->barcode;
            $obj['image'] = $value[0]['items']->image;
            $sum = 0;
            foreach ($value as $key2 => $value2) {
                $obj['quantityData'][] = ['quantity'=>$value2['quantity'] , 'order_id'=> $value2['order_id']];
                $sum += $value2['quantity'] ;


            }
            $obj['quantity_total'] =$sum;
            array_push($array, $obj);
            unset($obj['quantityData']);
//            unset($obj['quantity_total']);

        }

        if (count($array)) {

            return $this->successResponse('UpdateDone', $array);
        } else {
            $error[] = [
                'filed' => 'الاصناف',
                'message' => "لا يوجد اصناف ناقصة "
            ];
            return $this->generalResponse($this->error_code, " لا يوجد اصناف ناقصة ", null, $error);
        }
//        return response()->json($array, OK);

    }

    public function addUpdateLocation(Request $request){
//


        try {
            //validation rules
            $rules = [
                'customer_address_id' => 'required|exists:customer_addresses,id',
                'latitude' => 'required',
                'longitude' => 'required',
            ];

            $messsages = [
                'customer_address_id.required' => 'رقم العنوان مطلو يوج خلل ', //'الرجاء ادخال رقم الجوال',
                'latitude.required' => 'خط العرض مطلوب يرجى ادخاله',
                'longitude.required' => 'خط الطول مطلوب يرجى ادخاله',
                'customer_address_id.exists' => 'رقم العنوان غير صحيح ',
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $address = new RequestsToUupdateAddresses();
            $address->customer_address_id = $request->customer_address_id;
            $address->delivery_team_id = $request->authData['id'];
            $address->latitude = $request->latitude;
            $address->longitude = $request->longitude;
            $address->compound_name = $request->compound_name;
            $address->building_number = $request->building_number;
            $address->apartment_number = $request->apartment_number;
            $address->floor_number = $request->floor_number;
            $address->other_details = $request->other_details;
            $address->save();


            if ($address) {

                return $this->successResponse('نجحت العملية  ', $address);
            } else {
                $errorArray[] = [
                    'filed' => 'add',
                    'message' => 'خطا في الاضافة'
                ];
                $array = [
                    "code" => 400,
                    "message" => 'خطا في الاضافة',
                    "errors" => $errorArray
                ];
                return response()->json($array, OK);
            }


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

    }

    public function locations(Request $request)
    {

        //try{
        $langs = $request->header('Accept-Language');
       $DeliveryTeam =  DeliveryTeam::where('access_token', $request->header('Access-token'))->first();
        $data = Locations::select('id', 'name_ar', 'name_tr')
            ->with(['location_data'])
            ->where('active', 1)
            ->where('country_id', $DeliveryTeam->country_id);
//                ->where('lang',1)
//                ->get();
        if ($langs == 'ar') {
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


    public function fetchedOrderItem(Request $request)
    {
        //$request->id
        $orderData = OrderItems::where('order_id',$request->order_id)->where('item_id',$request->item_id)->first();
        if ($orderData) {
            $orderData->is_fetched = 0;
            $orderData->save();
            return $this->successResponse('UpdateDone', ['is_fetched' => $orderData->is_fetched]);
        } else {
            $error[] = [
                'filed' => 'الطلب',
                'message' => "الصنف غير موجود"
            ];
            return $this->generalResponse($this->error_code, " الصنف غير موجود في هذا الطلب", null, $error);
        }


    }

    public function AddInvoiceOrders(Request $request){
        try {
            //validation rules
            $rules = [
                'order_id' => 'required|exists:orders,id',
                'amount' => 'required',
            ];

            $messsages = [
                'order_id.required' => 'رقم الطلبية موطلوب ',
                'amount.required' => 'الرجاء ادخال المبلغ ',
                'order_id.exists' => 'رقم الطلبية غير صحيح ',
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $order = Orders::find($request->order_id);


            $obj = new OrdersTransaction();
            $obj->order_id = $request->order_id;
            $obj->customer_id = $order->customer_id;
            $obj->amount = $request->amount;
            $obj->save();

            return $this->successResponse('Added Invoice Done', $obj);

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
    }

    public function CustomerWallet(Request $request){
        try {
            //validation rules
            $rules = [
                'order_id' => 'required|exists:orders,id',
                'amount' => 'required',
            ];

            $messsages = [
                'order_id.required' => 'رقم الطلبية موطلوب ',
                'amount.required' => 'الرجاء ادخال المبلغ ',
                'order_id.exists' => 'رقم الطلبية غير صحيح ',
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $order = Orders::find($request->order_id);


            $obj = new OrdersTransaction();
            $obj->order_id = $request->order_id;
            $obj->customer_id = $order->customer_id;
            $obj->amount = $request->amount;
            $obj->save();

            return $this->successResponse('Added Invoice Done', $obj);

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
    }


    public function DeliveryAmount(Request $request){
        try {
            //validation rules
            $rules = [
                'order_id' => 'required|exists:orders,id',
                'amount' => 'required',
                'delivery_type' => 'required',
            ];

            $messsages = [
                'order_id.required' => 'رقم الطلبية موطلوب ',
                'amount.required' => 'الرجاء ادخال المبلغ ',
                'order_id.exists' => 'رقم الطلبية غير صحيح ',
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $obj = Orders::find($request->order_id);

            $obj->delivery_amount = $request->amount;
            $obj->delivery_type = $request->delivery_type;
            if($request->notes)
                $obj->delivery_notes = $request->notes;

            $obj->save();
            return $this->successResponse('Added Amount Done', $obj);

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
    }
    public function placesIndex(Request $request){
        $langs = $request->header('Accept-Language');
        $DeliveryTeam =  DeliveryTeam::where('access_token', $request->header('Access-token'))->first();


        $ids = CountryPlaces::where('country_id' , $DeliveryTeam->country_id)->pluck('place_id');
        if($langs == 'ar'){
            $select = ['id','name_ar as name'];
        }elseif($langs == 'tr'){
            $select = ['id','name_tr as name'];
        }else{
            $select = ['id','name_en as name'];
        }

        $data = Places::whereIn('id',$ids)->select($select)->get();

        return $this->successResponse('Fetched Successfully', $data);
    }


    public function updateLocation(Request $request)
  {

    try {
      //validation rules
      $rules = [
        'address_id' => 'required|exists:customer_addresses,id',
        'order_id' => 'required|exists:orders,id',
        //'name' => 'required',
        'latitude' => 'required',
        'longitude' => 'required',
      ];

      $messsages = [
        'id.required' => trans('api_errors.id_required'), //'الرجاء ادخال رقم الجوال',
        'id.exists' => trans('api_errors.id_exists'), //'الرجاء ادخال رقم الجوال',
        //'name.required' => trans('api_errors.name_required'), //'الرجاء ادخال رقم الجوال',
        'latitude.required' => trans('api_errors.latitude_required'),
        'longitude.required' => trans('api_errors.longitude_required'),
      ];

      $validator = Validator::make($request->all(), $rules, $messsages);
      if ($validator->fails()) {
        return $this->validationErrorResponse($validator);
      }

      $request['location_id'] = $this->GetArea($request->latitude, $request->longitude);
//            dd($request['location_id']);

      $orders = Orders::FindOrFail($request->order_id);
      if (!$orders) {
        return $this->failedResponse('Error Orders');
      }

      $address = CustomerAddresses::where('id', $request->address_id)->where('customer_id', $orders->customer_id)->first();
      if (!$address) {
        return $this->failedResponse('Error address');
      }

      $address->update($request->all());


      if($request->places){

        try{
          $places = json_decode($request->places);
          CustomerPlaces::where('address_id',$address->id)
            ->where('customer_id',$orders->customer_id)
            ->delete();
          foreach ($places as $place){
            if(!empty($place->details)){
              $insert[] = [
                'customer_id' => $orders->customer_id,
                'address_id' => $address->id,
                'place_id' => $place->place_id,
                'details' => $place->details,
              ];
            }

          }
          if(isset($insert)){
            CustomerPlaces::insert($insert);
          }
        }catch (\Exception $e){

        }
      }

    } catch (\Exception $exception) {
      return $this->internalErrorResponse($exception);
    }


    return $this->createResponse('Location Updated Successfully', ['Location_data' => $address]);


  }

}
