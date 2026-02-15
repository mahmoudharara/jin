<?php

namespace App\Http\Controllers\API;

use App\AppsModel;
use App\Customer;
use App\Http\Resources\ItemResource;
use App\Http\Resources\ItemCollection;
use App\CustomerAddresses;
use App\OrdersTransaction;
use App\CustomerNotification;
use App\TimeWorkingDaily;
use App\Items;
use App\LocationsWorkTime;
use App\Locations;
use App\Notifications\NewOrders;
use App\Order;
use App\OrderItems;
use App\Orders;
use App\ItemsPrice;
use App\Country;
use App\StoreItemTransactions;
/*use App\NewOrderItems;
use App\NewOrder;*/

use App\PromoCode;
use App\Providers\FCMServiceProvider;
use App\Providers\PusherServiceProvider;
use App\TimeWorking;
//use App\TimeWorkingDaily;
use App\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Notification;
use Validator;
use function GuzzleHttp\Psr7\str;

class OrdersController extends APIController
{
    protected $FCM, $Pusher;
    private $error_code = 400;

    public function __construct()
    {
        date_default_timezone_set('Europe/Istanbul');
        $this->FCM = new FCMServiceProvider();
        $this->Pusher = new PusherServiceProvider();
        $this->middleware('APILanguage');
        $this->middleware('API'/*, ['only' => ['Store','Update','AppendItems','GetOrder','GetOrderEdit','Offline',
        'Online','GetOrderByID','Delete','GetCartByID','GetTimesByID','GetLocationByID',
        'checkPromo',
        'NewStore',
        'NewUpdate',
        'NewOffline',
        'NewOnline',
        'GetNewOrderByID',
        'GetNewCartByID',
        'GetNewTimesByID',
        'GetNewLocationByID',
        ]]*/);

    }

    public function checkItem($location_id, $items)
    {
        try {


            $customerAddresses = CustomerAddresses::find($location_id);
            $location_id = $customerAddresses->location_id;
            $items = json_decode($items);
            $err_s = null;
            foreach ($items as $item) {
                $items_data = Items::where('id', $item->item_id)->first();
                $items_data_Json = json_decode(
                    json_encode(
                        (new ItemResource($items_data))
                            ->toResponse(null)
                            ->getData()
                            ->data
                    ),
                    true);

                if ($items_data_Json['discount_price'] != 0) {
                    $items_data_Json['price'] = $items_data_Json['discount_price'];
                }
                $prices = ItemsPrice::where('item_id', $item->item_id)->where('location_id', $location_id)->first();
                //return response()->json($prices);
                if ($prices) {
                    if ($prices->discount_price != 0) {
                        $items_data_Json['price'] = $prices->discount_price;
                    } else {
                        $items_data_Json['price'] = $prices->price;
                    }

                }

//                trans('panel.big')
                if ($items_data_Json['price'] != $item->price) {
                    $err_s[] = [
                        'item_id' => $items_data_Json['id'],
                        'data' => $items_data_Json['price'],
                        'name' => $items_data_Json['name'],
                        'image' => $items_data_Json['image'],
                        'type' => 1,
                        'hint' => trans('api_text.changePrice', ['price' => $item->price, 'priceAfter' => $items_data_Json['price']]),

                    ];
                }

                if (($items_data_Json['quantity'] < $item->quantity) && $items_data_Json['quantity'] != 0) {
                    $err_s[] = [
                        'item_id' => $items_data_Json['id'],
                        'data' => $items_data_Json['quantity'],
                        'name' => $items_data_Json['name'],
                        'image' => $items_data_Json['image'],
                        'type' => 2,
                        'hint' => trans('api_text.changeQuantity', ['quantity' => $items_data_Json['quantity']]),
                    ];
                }


                if ($items_data_Json['highest_quantity'] < $item->quantity) {
                    $err_s[] = [
                        'item_id' => $items_data_Json['id'],
                        'name' => $items_data_Json['name'],
                        'data' => $items_data_Json['highest_quantity'],
                        'image' => $items_data_Json['image'],
                        'type' => 3,
                        'hint' => trans('api_text.changeLimit', ['limit' => $items_data_Json['highest_quantity']])

                    ];
                }

                if ($items_data_Json['quantity'] == 0) {
                    $err_s[] = [
                        'item_id' => $items_data_Json['id'],
                        'data' => $items_data_Json['quantity'],
                        'name' => $items_data_Json['name'],
                        'image' => $items_data_Json['image'],
                        'type' => 4,
                        'hint' => trans('api_text.StoreError')
                    ];
                }
                if (($items_data_Json['quantity'] - $item->quantity) < 0 && $items_data_Json['quantity'] != 0) {
                    $err_s[] = [
                        'item_id' => $items_data_Json['id'],
                        'data' => $items_data_Json['quantity'],
                        'name' => $items_data_Json['name'],
                        'image' => $items_data_Json['image'],
                        'type' => 4,
                        'hint' => trans('api_text.storeEmpty')
                    ];
                }


            }
            return $err_s;

        } catch (\Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }

    public function checkCart(Request $request)
    {
        try {

            $rules = [
                'location_id' => 'required|exists:customer_addresses,id',
                'items' => 'required|json'
            ];

            $messsages = [
                'exists' => trans('api_errors.id_exists'),
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);

            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }


            if (!is_null($this->checkItem($request->location_id, $request->items))) {
                $result['code'] = 200;
                $result['errors'] = $this->checkItem($request->location_id, $request->items);
                //$result['error'] = $err_s;
                return response()->json($result, 200);
                //return $this->createResponse('Orders Added Successfully', ['Order_data' => $result]);
            }

            $result['code'] = 200;
            $result['status'] = 1;
            $result['message'] = 'Error ';
            $result['error'] = null;
            return response()->json($result, 200);

        } catch (\Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }

    public function store(Request $request)
    {
        $langs = $request->header('Accept-Language');
        DB::beginTransaction();

        try {
            //validation rules
            $rules = [
//                'order_time_id' => 'required',
                'payment' => 'required|numeric',
//                'order_date' => 'required|date',
                'order_time_id' => 'required|exists:working_time_daily,id',
                'location_id' => 'required|exists:customer_addresses,id',
                'items' => 'required|json'
            ];

            $messsages = [
//                'order_date.required' => trans('api_errors.order_date_required'), //'الرجاء ادخال رقم الجوال',
//                'order_date.date' => trans('api_errors.order_date_date'), //'الرجاء ادخال رقم الجوال',
                'exists' => trans('api_errors.id_exists'),
            ];
            //validate request inputs
            $validator = Validator::make($request->all(), $rules, $messsages);
            //return response with status 422 that mean validation error
            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }
            $dataError = $this->checkItem($request->location_id, $request->items);
            if (!is_null($dataError)) {
                $result['code'] = 200;
                $result['errors'] = $dataError;
                $result['message'] = 'Error ';
                return response()->json($result, 200);
            }
            $order_type = 1;
            $order_date = Carbon::now()->addDay()->format('Y-m-d');
            if (isset($request->order_type)) {
                $order_type = $request->order_type;
                if ($order_type == 2) {
                    $order_date = Carbon::now()->format('Y-m-d');
                }

            }

            $items = json_decode($request->items);
            $location_data = CustomerAddresses::where('id', $request->location_id)->first();
            $locationsDatas = Locations::where('id', $location_data->location_id)->first();
            $Time_data = TimeWorkingDaily::where('id', $request->order_time_id)->first();
            $Customer = Customer::where('id', $request->authData['id'])->first();
            $dataOrder = [
                'location' => $location_data,
                'time' => $Time_data
            ];

            $obj = new Orders();
            $obj->customer_id = $request->authData['id'];
            $obj->order_date = $order_date;
            $obj->order_time_id = $request->order_time_id;
            $obj->location_id = $request->location_id;
            $obj->id_promo = $request->promo_id ?? 0;
            $obj->total_before = 0;
            $obj->discount = 0;
            $obj->total = 0;
            $obj->payment = $request->payment;
            $obj->order_type = $order_type;
            $obj->delivery_price = 0;

            $obj->data = json_encode($dataOrder);
            $obj->save();
            $this->FCM->addOrder($obj->id);
            $err = null;
            foreach ($items as $item) {
                $items_data = Items::where('id', $item->item_id)->first();

                $obj2 = new OrderItems();
                $obj2->order_id = $obj->id;
                $obj2->item_id = $item->item_id;
                $obj2->quantity = $item->quantity;
                $obj2->total_price = $item->price * $item->quantity;
                $obj2->data = json_encode($items_data);
                $obj2->save();

                $this->TransactionStore($locationsDatas->id, $obj->id, $item->item_id, $item->quantity, 2);


            }

            $prices = json_decode($locationsDatas->json_prices);
            if ($prices) {
                $count = count($prices);
            } else {
                $count = 0;
            }
            $i = 0;
            $delivery_price = $locationsDatas->delivery_price;
            if (!is_null($locationsDatas->delivery_price_after)) {
                $delivery_price = $locationsDatas->delivery_price_after;
            }


            if ($prices && $count != 0) {
                foreach ($prices as $p) {
                    if ($obj->total < $p->status) {
                        $delivery_price = $p->price_after;
                        break;
                    }


                }

            }


            if ($request->promo_id) {
                $res = PromoCode::where('id', $request->promo_id)->first();

                if ($res) {
                    $promoText = $res->promotext;
                    if ($res->type == 0) {
                        $discount = $obj->total * ($res->discount / 100);
                    } else {
                        $discount = $res->discount;
                    }
                }
            }

            $obj->discount = $discount ?? 0;
            $obj->promotext = $promoText ?? '';
            $obj->delivery_price = $delivery_price;
            $obj->save();
            $result['discount'] = number_format(floatval($obj->discount), 2, '.', '');
            $result['id'] = $obj->id;
            $result['total'] = $obj->total;
//                $result['time'] =  date("H:i", strtotime($Time_data->time_from)) . ' - ' . date("H:i", strtotime($Time_data->time_to));
            $appCode = $request->header('App-Code');

            $appCodeType = 1;

            $appData = AppsModel::where('code', $appCode)->first();
            if ($appData) {
                if ($appData->location_times == 2) {
                    $appCodeType = 2;
                }
            }
            if ($appCodeType == 1) {
                if ($langs == 'ar') {
                    $result['time'] = date('H:i', strtotime($Time_data->time_to)) . "-" . date('H:i', strtotime($Time_data->time_from));

                } else {
                    $result['time'] = date('H:i', strtotime($Time_data->time_from)) . "-" . date('H:i', strtotime($Time_data->time_to));

                }

            } else {

                $result['time'] = date('h:i', strtotime($Time_data->time_from)) . "-" . date('h:i', strtotime($Time_data->time_to)) . ' ' . $this->getPeriod($Time_data->time_to, $langs);

            }

            $result['date'] = $this->getDayWithDate($obj->order_date, $langs);
            $result['location'] = $location_data->name;
            $result['payment'] = $obj->payment;
            $result['delivery_price'] = $obj->delivery_price;
            $result['totalAfterDelivery'] = $obj->total + $obj->delivery_price;
            $token = $locationsDatas->token;
            $chat_id = $locationsDatas->chat_id;
            if ($token && $chat_id) {
                try {
                    $client = new Client();
                    $client->request('POST', 'https://api.telegram.org/bot' . $token . '/sendMessage', [
                        'form_params' => [
                            'text' => urldecode("رقم الطلب :# " . $obj->id . "\n" .
                                "العملية :طلبية  جديد" . "\n" .
                                "الزبون:" . $Customer['first_name'] . " " . $Customer['last_name'] . "\n" .
                                "اجمالي الطلبية :" . $obj->total . "\n"),
                            'chat_id' => $chat_id
                        ]
                    ]);
                } catch (\Exception $exception) {
                }
            }


            DB::commit();
            try {
                $users = User::all();

                $arrayUser = [];
                foreach ($users as $user) {
                    if ($user->role_id == 4 || $user->role_id == 5) {

                        if (in_array($locationsDatas->country_id, json_decode($user->countries))) {
                            array_push($arrayUser, $user);
                        }
                    } else {

                        if (is_array(json_decode($user->locations)) && in_array($location_data->location_id, json_decode($user->locations))) {
                            array_push($arrayUser, $user);
                        }
                    }
                }


                $body_ar = 'تم حجز طلبية جديدة رقم ' . $obj->id . ' بتاريخ ' . date('Y-m-d');
                $body_tr = 'Yeni bir sipariş no ' . $obj->id . ' verildi ' . date('Y-m-d');
                Notification::send($arrayUser, new NewOrders($obj, [
                    'title_ar' => $body_ar,
                    'title_tr' => $body_tr,
                    'id' => $obj->id,
                    'type' => 0
                ]));
                $notify_data = [
                    'title_ar' => $body_ar,
                    'title_tr' => $body_tr,
                    'id' => $obj->id,
                    'type' => 0
                ];

                $notify = new CustomerNotification();
                $notify->customer_id = $request->authData['id'];
                $notify->data = json_encode($notify_data);
                $notify->save();
                $this->Pusher->Push($notify);
                CustomerNotification::where('id', $notify->id)->delete();
            } catch (\Exception $exception) {
            }

            //unset($obj->active);
            return $this->createResponse('Orders Added Successfully', ['Order_data' => $result]);


        } catch
        (\Exception $e) {
            DB::rollback();
            return $this->internalErrorResponse($e);
        }


    }

    public function update(Request $request)
    {
        $langs = $request->header('Accept-Language');
        $order = Orders::find($request->order_id);
        $request['location_id'] = $order->location_id;
        DB::beginTransaction();

        try {

            $rules = [
                'payment' => 'required|numeric',
                'location_id' => 'required|exists:customer_addresses,id',
                'items' => 'required|json'
            ];

            $messsages = [
                'exists' => trans('api_errors.id_exists'),
            ];
            $validator = Validator::make($request->all(), $rules, $messsages);
            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }
            $storeItemTransactions = StoreItemTransactions::where('order_id', $request->order_id)->where('transaction_type_id', 2)->get();
            StoreItemTransactions::where('order_id', $request->order_id)->where('transaction_type_id', 2)->delete();
            $dataError = $this->checkItem($order->location_id, $request->items);
            if (!is_null($dataError)) {
                StoreItemTransactions::insert($storeItemTransactions);
                $result['code'] = 200;
                $result['errors'] = $dataError;
                $result['message'] = 'Error ';
                return response()->json($result, 200);
            }


            $customerAddresses = CustomerAddresses::find($order->location_id);
            $items = json_decode($request->items);
            $Customer = Customer::where('id', $request->authData['id'])->first();
            OrderItems::where('order_id', $request->order_id)->delete();

            $locationsDatas = Locations::where('id', $customerAddresses->location_id)->first();


            $err = null;
            foreach ($items as $item) {
                $items_data = Items::where('id', $item->item_id)->first();
                $obj2 = new OrderItems();
                $obj2->order_id = $request->order_id;
                $obj2->item_id = $item->item_id;
                $obj2->quantity = $item->quantity;
                $obj2->total_price = $item->price * $item->quantity;
                $obj2->data = json_encode($items_data);
                $obj2->save();

                $this->TransactionStore(json_decode($order->data)->location->location_id, $request->order_id, $item->item_id, $item->quantity, 2);


            }

            $prices = json_decode($locationsDatas->json_prices);
            if ($prices) {
                $count = count($prices);
            } else {
                $count = 0;
            }

            $delivery_price = $locationsDatas->delivery_price;
            if (!is_null($locationsDatas->delivery_price_after)) {
                $delivery_price = $locationsDatas->delivery_price_after;
            }
            $i = 0;

            if ($prices && $count != 0) {
                foreach ($prices as $p) {
                    if ($order->total < $p->status) {
                        $delivery_price = $p->price_after;
                        break;
                    }


                }
            }

            if ($request->order_time_id != 0) {
                $Time_data = TimeWorkingDaily::where('id', $request->order_time_id)->first();
                $dataOrder['time'] = $Time_data;
                $order->order_time_id = $request->order_time_id;
            } else {
                $dataOrder['time'] = json_decode($order->data)->time;
            }


            $res = PromoCode::where('id', $order->id_promo)->first();

            if ($res) {
                if ($res->type == 0) {
                    $discount = $order->total * ($res->discount / 100);
                } else {
                    $discount = $res->discount;
                }

            }
            if ($request->order_type != $order->order_type) {

                $order_type = $request->order_type;
                if ($order_type == 2) {
                    $order_date = Carbon::now()->format('Y-m-d');
                } else {
                    $order_date = Carbon::now()->addDay()->format('Y-m-d');
                }
                $order->order_date = $order_date;
                $order->order_type = $order_type;
            }

            $order->discount = $discount ?? 0;
            $order->promotext = $promoText ?? '';
            $order->delivery_price = $delivery_price;


            $order->save();
            $result['discount'] = number_format(floatval($order->discount), 2, '.', '');
            $result['id'] = $order->id;
            $result['total'] = $order->total;

            $result['time'] = date("H:i", strtotime($dataOrder['time']->time_from)) . ' - ' . date("H:i", strtotime($dataOrder['time']->time_to));

            $result['date'] = $this->getDayWithDate($order->order_date, $langs);
            $result['location'] = json_decode($order->data)->location->name;
            $result['payment'] = $order->payment;
            $result['delivery_price'] = $order->delivery_price;
            $result['totalAfterDelivery'] = $order->total + $order->delivery_price;


            $token = $locationsDatas->token;
            $chat_id = $locationsDatas->chat_id;
            if ($token && $chat_id) {
                try {
                    $client = new Client();
                    $client->request('POST', 'https://api.telegram.org/bot' . $token . '/sendMessage', [
                        'form_params' => [
                            'text' => urldecode("رقم الطلب :# " . $order->id . "\n" .
                                "العملية :تعديل طلبية" . "\n" .
                                "الزبون:" . $Customer['first_name'] . " " . $Customer['last_name'] . "\n" .
                                "اجمالي الطلبية :" . $order->total . "\n"),
                            'chat_id' => $chat_id
                        ]
                    ]);
                } catch (\Exception $exception) {
                }
            }
            try {
                $users = User::all();

                $arrayUser = [];
                foreach ($users as $user) {
                    if ($user->role_id == 4 || $user->role_id == 5) {
                        if (in_array($locationsDatas->country_id, json_decode($user->countries))) {
                            array_push($arrayUser, $user);
                        }
                    } else {

                        if (is_array(json_decode($user->locations)) && in_array(json_decode($order->data)->location->location_id, json_decode($user->locations))) {
                            array_push($arrayUser, $user);
                        }
                    }
                }
                $body_ar = 'تم حجز طلبية جديدة رقم ' . $order->id . ' بتاريخ ' . date('Y-m-d');
                $body_tr = 'Yeni bir sipariş no ' . $order->id . ' verildi ' . date('Y-m-d');
                Notification::send($arrayUser, new NewOrders($order, [
                    'title_ar' => $body_ar,
                    'title_tr' => $body_tr,
                    'id' => $order->id,
                    'type' => 0
                ]));
                $notify_data = [
                    'title_ar' => $body_ar,
                    'title_tr' => $body_tr,
                    'id' => $order->id,
                    'type' => 0
                ];

                $notify = new CustomerNotification();
                $notify->customer_id = $request->authData['id'];
                $notify->data = json_encode($notify_data);
                $notify->save();
                $this->Pusher->Push($notify);
                CustomerNotification::where('id', $notify->id)->delete();
            } catch (\Exception $exception) {
            }


            DB::commit();


            //unset($obj->active);
            return $this->createResponse('Orders Added Successfully', ['Order_data' => $result]);


        } catch
        (\Exception $e) {
            DB::rollback();
            return $this->internalErrorResponse($e);
        }


    }

    public function delete(Request $request)
    {


        $result = Orders::where('id', $request->order_id)->where('customer_id', $request->authData['id'])->first();
        OrderItems::where('order_id', $request->order_id)->delete();
        $Customer = Customer::where('id', $request->authData['id'])->first();
        StoreItemTransactions::where('order_id', $request->order_id)->where('transaction_type_id', 2)->delete();

        if ($result) {
            $token = $result->location_data->location->token;
            $chat_id = $result->location_data->location->chat_id;

            if ($token &&  $chat_id) {
                try {
                    $client = new Client();
                    $client->request('POST', 'https://api.telegram.org/bot' . $token . '/sendMessage', [
                        'form_params' => [
                            'text' => urldecode("رقم الطلب :# " . $request->order_id . "\n" .
                                "العملية :الغاء الطلبية " . "\n" .
                                "الزبون:" . $Customer['first_name'] . " " . $Customer['last_name'] . "\n"
                            ),
                            'chat_id' => $chat_id
                        ]
                    ]);
                } catch (\Exception $exception) {
                }
            }
            $result->delete();
            return $this->successResponse('Deleted Successfully', [
                'status' => 1,
                'message' => 'Successfully Deleted'
            ]);
        } else {
            return $this->successResponse('Error Deleted', [
                'status' => 0,
                'message' => 'Error in server Try Again'
            ]);
        }
    }

    public function checkPromo(Request $request)
    {

        try {
            $rules = [
                'codetext' => 'required|exists:promo_code,codetext',
            ];
            $messsages = [
                'codetext.required' => 'الكود مطلوب',
                'exists' => 'عذرا كود الخصم خاطئ',
            ];

            $validator = Validator::make($request->all(), $rules, $messsages);
            if ($validator->fails()) {
                return $this->validationErrorResponse($validator);
            }

            $res = PromoCode::where('active', 1)
                ->where('codetext', $request->codetext)
                ->where('country_id', $request->authData['country_id'])
                ->where('date_from', '<=', date('Y-m-d'))
                ->where('date_to', '>=', date('Y-m-d'))
                ->select(['id', 'type', 'discount', 'once'])
                ->first();

            if (!$res) {

                $message = trans('file.expired');
                $error[] = [
                    'filed' => 'codetext',
                    'message' => $message
                ];
                return $this->generalResponse($this->error_code, $message, null, $error);
            }

            if ($res->once == 0) {
                $data = Orders::where('id_promo', $res->id)->where('customer_id', $request->authData['id'])->first();

                if ($data) {

                    $message = trans('file.usedPromoError');
                    $error[] = [
                        'filed' => 'codetext',
                        'message' => $message
                    ];
                    return $this->generalResponse($this->error_code, $message, null, $error);
                }

            }

            return $this->successResponse('Fetched Successfully', $res);


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }
    }

    public function addNote(Request $request)
    {

        $order = Orders::find($request->order_id);

        if ($order) {
            $order->note = $order->note . '  ' . $request->note;
            $order->save();
            return $this->createResponse(' Note Added Successfully', []);
        } else {
            return $this->failedResponse('Fetched Error');
        }
    }

    public function online(Request $request)
    {

//        dd($request->all());
        $language = $request->header('Accept-Language');
        $country = Country::where('id', $request->country_id)->first();
        if ($country['p_lang'] == $language) {
            $name = 'name_ar';
            $unit = 'unit_name_ar';
        } else {
            $name = 'name_tr';
            $unit = 'unit_name_tr';
        }

        try {

            $data = Orders::with(['location_data', 'time_data',
                'Items_data'])->where('customer_id', $request->authData['id'])
                ->whereDate('order_date', '>=', Carbon::now())
//                ->where('status', 1)
                ->where('delivery_status', '!=', 3)
                ->orderby('id', 'desc')
                ->get();

            $now = [];
            foreach ($data as $item) {
                $aa = [];
                foreach ($item['items_data'] as $dd) {
                    $aa[] = [
                        'id' => $dd['item_id'],
                        'image' => json_decode($dd['data'])->image,
                        'name' => json_decode($dd['data'])->$name ?? '',
                        'quantity' => (string)$dd['quantity'],
                        'total_price' => number_format(floatval($dd['total_price']), 2, '.', ''),
                        'unit' => json_decode($dd['data'])->$unit ?? ''
                    ];
                }

                $location = json_decode($item['data'])->location->name;
                $dailayStatus = 0;
                $tomorrowStatus = 0;
                $locationsData = Locations::where('id', json_decode($item['data'])->location->location_id)->first();
                if ($locationsData) {
                    $locations = LocationsWorkTime::where('location_id', $locationsData['id'])
                        ->pluck('work_time_id')->toArray();
                    $dataTimeWorkingDaily = TimeWorkingDaily::where('active', 1)->whereIn('type', ['2', '3'])
                        ->whereIn('id', $locations)
                        ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();
                    $dataTimeWorkingTommorw = TimeWorkingDaily::where('active', 1)->whereIn('type', ['1', '3'])
                        ->whereIn('id', $locations)
                        ->select('id', 'time_from', 'time_to')->OrderBy('ordered', 'asc')->get();
                    if (count($dataTimeWorkingDaily)) {
                        $dataSetDataWorkingTimeDayily = $this->SetDataWorkingTimeDayilyCount($dataTimeWorkingDaily, $locationsData['id'], 2);
                        if (count($dataSetDataWorkingTimeDayily) != 0) {
                            $dailayStatus = 1;
                        }
                    }
                    if (count($dataTimeWorkingTommorw)) {
                        $dataSetDataWorkingTimeDayilyCount = $this->SetDataWorkingTimeDayilyCount($dataTimeWorkingTommorw, $locationsData['id'], 1);
                        if (count($dataSetDataWorkingTimeDayilyCount) != 0) {
                            $tomorrowStatus = 1;
                        }
                    }
                    $dailayActive = $locationsData['is_work_time_today'];
                    $tomorrowActive = $locationsData['is_work_time'];
                } else {
                    $dailayActive = 0;
                    $tomorrowActive = 0;
                }
                if (isset(json_decode($item->data)->time->time_from)) {

                    if (date('A', strtotime(json_decode($item['data'])->time->time_to)) == 'AM' || date('A', strtotime(json_decode($item['data'])->time->time_to)) == "am") {
                        $tt = trans('api_text.am');
                    } else {
                        $tt = trans('api_text.pm');
                    }
                    $appCode = $request->header('App-Code');

                    $appCodeType = 1;

                    $appData = AppsModel::where('code', $appCode)->first();
                    if ($appData) {
                        if ($appData->location_times == 2) {
                            $appCodeType = 2;
                        }
                    }
                    if ($appCodeType == 1) {
                        if ($language == 'ar') {
                            $itemTime = date('H:i', strtotime(json_decode($item['data'])->time->time_to)) . "-" . date('H:i', strtotime(json_decode($item['data'])->time->time_from));

                        } else {
                            $itemTime = date('H:i', strtotime(json_decode($item['data'])->time->time_from)) . "-" . date('H:i', strtotime(json_decode($item['data'])->time->time_to));

                        }

                    } else {
                        $itemTime = date('h:i', strtotime(json_decode($item['data'])->time->time_to)) . "-" . date('h:i', strtotime(json_decode($item['data'])->time->time_from)) . ' ' . $tt;

                    }

                } else {
                    $itemTime = '';
                }
                if ((Carbon::now()->format('d/m/Y') == Carbon::parse($item['order_date'])->format('d/m/Y')) && $dailayActive == 0) {
                    $dailayActive = "2"; // this state for update if dailay not active and the order  is today
                    $dailayStatus = "1";
                }

                $totalAfterDelivery = $item['total'] + ($item['delivery_price'] - $item['delivery_price_discount']);
                $delivery_price = $item['delivery_price'] - $item['delivery_price_discount'];
                $now['orders'][] = [
                    'id' => $item['id'],
                    'order_type' => (string)$item['order_type'],
                    'dailayActive' => (string)$dailayActive,
                    'tomorrowActive' => (string)$tomorrowActive,
                    'dailayActiveDate' => $this->getDayWithDate(Carbon::now(), $language),
                    'tomorrowActiveDate' => $this->getDayWithDate(Carbon::now()->addDay(), $language),
                    'dateTomorrow' => $this->getDate(Carbon::now()->addDay()),
                    'dateDailay' => $this->getDate(Carbon::now()),
                    'total' => $item['total'],
                    'orderDate' => Carbon::parse($item['order_date'])->format('d/m/Y'),
                    'date' => $this->getDayWithDate($item['order_date'], $language),
                    'payment' => (string)$item['payment'],
                    'delivery_status' => (string)$item['delivery_status'],
                    'delivery_price' => (string)$delivery_price,
                    'totalAfterDelivery' => (string)$totalAfterDelivery,
                    'discount' => number_format(floatval($item['discount']), 2, '.', ''),
                    'location' => $location,
                    'time' => $itemTime,
                    'items_data' => $aa,
                    'dailayStatus' => $dailayStatus,
                    'tomorrowStatus' => $tomorrowStatus,
                    'location_id' => isset($locationsData->id) ? $locationsData->id : 5,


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

    public function Offline(Request $request)
    {
        $language = $request->header('Accept-Language');
        $country = Country::where('id', $request->country_id)->first();
        if ($country['p_lang'] == $language) {
            $name = 'name_ar';
            $unit = 'unit_name_ar';
        } else {
            $name = 'name_tr';
            $unit = 'unit_name_tr';
        }
        try {
            $customerId = $request->authData['id'];
            $data = Orders::with(['location_data', 'time_data',
                'Items_data'])->where('customer_id', $request->authData['id'])
                ->whereDate('order_date', '<', Carbon::now())
                ->orWhere(function ($query) use ($customerId) {
                    $query->where('customer_id', $customerId)
                        ->where('delivery_status', 3);
                })
                ->orderby('id', 'desc')->paginate();
            $now = [];
            //return response()->json($request->authData['id'],200);
            $dataPaging = $this->extractPagination($data, 'orders');
            if ($dataPaging['orders']) {
                foreach ($dataPaging['orders'] as $item) {
                    $aa = [];
                    foreach ($item['items_data'] as $dd) {

                        $aa[] = [
                            'id' => $dd['item_id'],
                            'image' => json_decode($dd['data'])->image,
                            'name' => json_decode($dd['data'])->$name,
                            'quantity' => $dd['quantity'],
                            'total_price' => number_format(floatval($dd['total_price']), 2, '.', ''),//$dd['total_price'],
                            'unit' => json_decode($dd['data'])->$unit ?? ''
                        ];
                    }

                    $location = json_decode($item['data'])->location->name;

                    $locationsData = Locations::where('id', json_decode($item['data'])->location->location_id)->first();
                    if ($locationsData) {


                        $dailayActive = $locationsData['is_work_time_today'];
                        $tomorrowActive = $locationsData['is_work_time'];
                    } else {
                        $dailayActive = 0;
                        $tomorrowActive = 0;

                    }
                    if (date('A', strtotime(json_decode($item['data'])->time->time_to)) == 'AM' || date('A', strtotime(json_decode($item['data'])->time->time_to)) == "am") {
                        $tt = trans('api_text.am');
                    } else {
                        $tt = trans('api_text.pm');
                    }

                    $appCode = $request->header('App-Code');

                    $appCodeType = 1;

                    $appData = AppsModel::where('code', $appCode)->first();
                    if ($appData) {
                        if ($appData->location_times == 2) {
                            $appCodeType = 2;
                        }
                    }
                    if ($appCodeType == 1) {
                        if ($language == 'ar') {
                            $itemTime = date('H:i', strtotime(json_decode($item['data'])->time->time_to)) . "-" . date('H:i', strtotime(json_decode($item['data'])->time->time_from));

                        } else {
                            $itemTime = date('H:i', strtotime(json_decode($item['data'])->time->time_from)) . "-" . date('H:i', strtotime(json_decode($item['data'])->time->time_to));

                        }

                    } else {
                        $itemTime = date('h:i', strtotime(json_decode($item['data'])->time->time_to)) . "-" . date('h:i', strtotime(json_decode($item['data'])->time->time_from)) . ' ' . $tt;

                    }

//                     dd($this->getDayWithDate($item['order_date'], $langs));
                    $now['orders'][] = [
                        'id' => $item['id'],
                        'total' => $item['total'],
                        'order_type' => (string)$item['order_type'],
                        'dailayActive' => (string)$dailayActive,
                        'tomorrowActive' => (string)$tomorrowActive,
                        'payment' => (string)$item['payment'],

                        'delivery_status' => (string)$item['delivery_status'],
                        'delivery_price' => (string)($item['delivery_price'] - $item['delivery_price_discount']),
                        'totalAfterDelivery' => (string)($item['total'] + ($item['delivery_price'] - $item['delivery_price_discount'])),
//                        'date' => $item['order_date'],
                        'date' => $this->getDayWithDate($item['order_date'], $language),
                        'discount' => number_format(floatval($item['discount']), 2, '.', ''),
                        'location' => $location,
                        'time' => $itemTime,
//                      'time' => date("H:i", strtotime(json_decode($item['data'])->time->time_from)) . ' - ' . date("H:i", strtotime(json_decode($item['data'])->time->time_to)),
                        'items_data' => $aa
                    ];


                }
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


            $now['pagination'] = $dataPaging['pagination'];


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $now);
    }


    public function getSpacific(Request $request, $id)
    {
        $language = $request->header('Accept-Language');
        $country = Country::where('id', $request->country_id)->first();
        if ($country['p_lang'] == $language) {
            $name = 'name_ar';

        } else {
            $name = 'name_tr';

        }

        try {

            $data = OrderItems::where('order_id', $id)->with('Items')->get();

            foreach ($data as $dd) {
                $price = $dd['total_price'] / $dd['quantity'];
                $now['order_items'][] = [
                    'id' => $dd['item_id'],
                    'image' => json_decode($dd['data'])->image,
                    'name' => json_decode($dd['data'])->$name,
                    'price' => (string)$price,
                    'total_price' => (string)$dd['total_price'],
                    'count' => (string)$dd['quantity'],
                    'quantity' => (string)json_decode($dd['data'])->quantity,
                    'amount_increase' => "1",
                    'highest_quantity' => (string)json_decode($dd['data'])->highest_quantity,
                ];


            }

            if (!isset($now['order_items'])) $now['order_items'] = null;


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $now);
    }


    /*********************************************/

}
