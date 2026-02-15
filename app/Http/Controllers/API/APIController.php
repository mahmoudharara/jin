<?php

namespace App\Http\Controllers\API;

use App\Order;
use Carbon\Carbon;
use Illuminate\Routing\Controller as BaseController;
use App\LocationData;
use App\Locations;
use App\LocationsWorkTime;
use App\Orders;
use App\OrdersTransaction;
use App\StoreItemTransactions;

/**
 * request has done successfully and maybe there's a data
 */
Const OK = 200;
/**
 * The request has been created successfully, and the response will be the created object
 */
Const CREATED = 200;
/**
 * The request has been accepted for processing, but the processing has not been completed
 */
Const FAILED = 202;

/**
 * There's an error in input validation and any bad requests
 */
Const BAD_REQUEST = 400;
Const UNAUTHORIZED = 401;

Const INTERNAL_ERROR = 500;


class APIController extends BaseController
{
    /**
     * @param int $code
     * @param string $message
     * @param array $data
     * @param array $errors
     * @return \Illuminate\Http\JsonResponse
     */

    public function TransactionStore($location_id,$order_id,$item_id,$quantity,$type){

        $locationsDatas = Locations::where('id', $location_id)->first();
        $location = $locationsDatas->id;
        if($locationsDatas->parent_id != 0){
            $location = $locationsDatas->parent_id;
        }
        if ($locationsDatas->store_status) {
            $objStoreItemTransactions = new StoreItemTransactions;
            $objStoreItemTransactions->item_id = $item_id;
            $objStoreItemTransactions->transaction_type_id = $type;
            $objStoreItemTransactions->amount = $quantity;
            $objStoreItemTransactions->location_id = $location;
            $objStoreItemTransactions->order_id = $order_id;
            $objStoreItemTransactions->save();

        }
    }


    public function generalResponse($code = OK, $message = '', $data = [], $errors = [])
    {
        $array = [
            "code" => $code,
            "message" => $message,
            "data" => $data,
            "errors" => $errors,
        ];
        return response()->json($array, OK);
    }

    /**
     * this response is for fetch data that have result only
     *
     * @param $message
     * @param array $data
     * @return \Illuminate\Http\JsonResponse
     */
    public function successResponse($message, $data = [])
    {
        $array = [
            "code" => OK,
            "message" => $message,
            "data" => $data,
        ];
        return response()->json($array, OK);
    }

    /**
     * @param $message
     * @return \Illuminate\Http\JsonResponse
     */
    public function failedResponse($message)
    {
        $array = [
            "code" => FAILED,
            "message" => $message,
        ];
        return response()->json($array, OK);
    }

    /**
     * @param $data
     * @return \Illuminate\Http\JsonResponse
     */
    public function createResponse($message, $data)
    {
        $array = [
            "code" => CREATED,
            "message" => $message,
            "data" => $data,
        ];
        return response()->json($array, OK);
    }

    /**
     * validation error in request data
     *
     * @param $validator
     * @return \Illuminate\Http\JsonResponse
     */
    public function validationErrorResponse($validator)
    {
        $errorArray = [];
        foreach ($validator->errors()->toArray() as $error) {
            $errorArray[] = [
                'filed' => array_keys($validator->errors()->toArray(), $error)[0],
                'message' => $error[0]
            ];
        }
        $array = [
            "code" => BAD_REQUEST,
            "message" => $validator->errors()->first(),
            "errors" => $errorArray,
        ];
        return response()->json($array, OK);
    }

    /**
     * system error
     *
     * @param \Exception $exception
     * @return \Illuminate\Http\JsonResponse
     */
    public function internalErrorResponse(\Exception $exception)
    {
        $array = [
            "code" => INTERNAL_ERROR,
            "message" => "حدث خطأ داخلي",
            "errors" => [
                'code' => $exception->getCode(),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile()
            ],
        ];
        return response()->json($array, OK);
    }

    public function internalError($exception, $message)
    {
        $array = [
            "code" => OK,
            "message" => $message,
            "errors" => $exception,
        ];
        return response()->json($array, OK);
    }

    public function badRequest($message)
    {
        $array = [
            "code" => BAD_REQUEST,
            "message" => $message,
        ];
        return response()->json($array, OK);
    }

    public function extract($index, $data)
    {
        foreach ($data->items() as $item) {
            $item[$index] = json_decode($item[$index]);
        }
        return $data;
    }

    public function UnSetData($indexs, $data)
    {
        foreach ($data->items() as $item) {
            foreach ($indexs as $index) {
                unset($item[$index]);
            }

        }
        return $data;
    }

    public function SetDataSlider($data)
    {
        $i = 1;
        foreach ($data->items() as $item) {
            if ($i == sizeof($data->items())) {
                $item['status'] = 1;
            } else {
                $item['status'] = 0;
            }
            $i++;
        }
        return $data;
    }


    public function SetDataWorkingTime($data)
    {
        foreach ($data as $item) {
            $item['time'] = date('H:i', strtotime($item['time_from'])) . " - " . date('H:i', strtotime($item['time_to']));

            $item['active'] = "1";
            unset($item['time_from']);
            unset($item['time_to']);
        }


        return $data;
    }

    public function SetDataWorkingTimeNew($data, $location_id, $lang,$type)
    {
        foreach ($data as $item) {
//            $item['time'] = date('H:i',strtotime($item['time_from']))." - ".date('H:i',strtotime($item['time_to']));
            if (date('A', strtotime($item['time_to'])) == 'AM' || date('A', strtotime($item['time_to'])) == "am") {
                $tt = trans('api_text.am');
            } else {
                if (date('H', strtotime($item['time_to'])) == "12") {
                    $tt = trans('api_text.am');
                } else {
                    $tt = trans('api_text.pm');
                }
            }
            if($lang != "ar"){
                if ($type == 1){
                    $item['time'] = date('H:i', strtotime($item['time_from'])) . "-" . date('H:i', strtotime($item['time_to']));
                }else{
                    $item['time'] = date('h', strtotime($item['time_from'])) . "-" . date('h', strtotime($item['time_to'])) . ' ' . $tt;
                }

            }else{
                if ($type == 1){
                    $item['time'] = date('H:i', strtotime($item['time_to'])) . "-" . date('H:i', strtotime($item['time_from']));
                }else{
                    $item['time'] = date('h', strtotime($item['time_to'])) . "-" . date('h', strtotime($item['time_from'])) . ' ' . $tt;
                }

            }
            $locationsWorkTime = LocationsWorkTime::where('location_id', $location_id)->where('work_time_type', 1)->where('work_time_id', $item['id'])->first();
            $item['status'] = "1";
            if ($locationsWorkTime) {

                $orderCount = Orders::whereDate('order_date', Carbon::now()->addDay())->where('order_type', 1)->where('order_time_id', $item['id'])->count();
                if ($locationsWorkTime['orders_number'] <= $orderCount) {
                    $item['active'] = "0";
                } else {
                    $item['active'] = "1";
                }


            } else {
                $item['active'] = "0";
                $item['status'] = "0";

            }


            unset($item['time_from']);
            unset($item['time_to']);
        }


        return $data;
    }

    public function SetDataWorkingTimeDayily($data, $location_id, $lang,$type)
    {
        foreach ($data as $item) {
             if (date('A', strtotime($item['time_to'])) == 'AM' || date('A', strtotime($item['time_to'])) == "am") {
                $tt = trans('api_text.am');
            } else {
                if (date('H', strtotime($item['time_to'])) == "12") {
                    $tt = trans('api_text.am');
                } else {
                    $tt = trans('api_text.pm');
                }

            }

            if($lang != "ar"){
                if ($type == 1){
                    $item['time'] = date('H:i', strtotime($item['time_from'])) . "-" . date('H:i', strtotime($item['time_to']));
                }else{
                    $item['time'] = date('h', strtotime($item['time_from'])) . "-" . date('h', strtotime($item['time_to'])) . ' ' . $tt;
                }

            }else{
                if ($type == 1){
                    $item['time'] = date('H:i', strtotime($item['time_to'])) . "-" . date('H:i', strtotime($item['time_from']));
                }else{
                    $item['time'] = date('h', strtotime($item['time_to'])) . "-" . date('h', strtotime($item['time_from'])) . ' ' . $tt;
                }
            }

            $locationsWorkTime = LocationsWorkTime::where('location_id', $location_id)->where('work_time_type', 2)->where('work_time_id', $item['id'])->first();
            if ($locationsWorkTime) {
                $orderCount = Orders::whereDate('order_date', Carbon::now())->where('order_type', 2)->where('order_time_id', $item['id'])->count();

                if (date('H', strtotime($item['time_from'])) > Carbon::now()->addMinutes(15)->format('H')) {
                    $item['status'] = "1";
                    if ($locationsWorkTime['orders_number'] <= $orderCount) {
                        $item['active'] = "0";
                    } else {
                        $item['active'] = "1";
                    }
                } else {
                    $item['status'] = "0";
                    $item['active'] = "0";
                }


            } else {
                $item['active'] = "0";
                $item['status'] = "0";
            }

            unset($item['time_from']);
            unset($item['time_to']);
        }


        return $data;
    }

    public function UnSetDataArray($indexs, $data)
    {
        foreach ($data->toArray() as $item) {
            foreach ($indexs as $index) {
                if (isset($item[$index]))
                    unset($item[$index]);
            }

        }
        return $data;
    }

    public function UnsetGeneralData($indexs, $data)
    {
        foreach ($data as $item) {
            foreach ($indexs as $index) {
                unset($item[$index]);
            }

        }

        return $data;
    }

    public function extractPagination($data, $name)
    {
        $arrayData = $data->toArray();
        if (empty($arrayData['data'])) {
            $arrayData['data'] = null;
        }
        $newData[$name] = $arrayData['data'];
        unset($arrayData['data']);
        $newData['pagination'] = $arrayData;
        return $newData;
    }

    public function extractPagination2($arrayData, $name)
    {
//        $arrayData = $data->toArray();

        if (empty($arrayData['data'])) {
            $arrayData['data'] = null;
        }
        $newData[$name] = $arrayData['data'];
        unset($arrayData['data']);
        $newData['pagination'] = $arrayData;
        return $newData;
    }

    public function GetArea($lat, $lng)
    {
//        $a = LocationData::all();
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

    public function GetLocationName($lat, $lng)
    {
        $a = LocationData::all();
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

    function getDays($lang)
    {
        if ($lang == 'ar') {
            $days = [
                0 => 'الاحد',
                1 => 'الاثنين',
                2 => 'الثلاثاء',
                3 => 'الاربعاء',
                4 => 'الخميس',
                5 => 'الجمعة',
                6 => 'السبت',

            ];
        } elseif ($lang == 'tr')  {
            $days = [
                0 => 'Pazar',
                1 => 'Pazartesi',
                2 => 'Salı',
                3 => 'Çarşamba',
                4 => 'Perşembe',
                5 => 'Cuma',
                6 => 'Cumartesi',
            ];
            /*$days = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
            ];*/

        }else{
            $days = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
            ];
        }


        return $days;
    }

    public function getDayWithDate($date, $lang)
    {

        $date = Carbon::parse($date);
        $day = $this->getDays($lang);
        return $day[$date->dayOfWeek] . ' ' . $date->format('d/m/Y');
//          return     $this->getDays($lang)  ;
    }

    public function getDate($date)
    {

        $date = Carbon::parse($date);

        return $date->format('d/m/Y');

    }

    public function getPeriod($time, $lang)
    {
        if ($lang == 'ar') {

            if (date('A', strtotime($time)) == 'AM' || date('A', strtotime($time)) == "am") {
                $tt = 'صباحاً';
            } else {
                $tt = 'مساءً';
            }
        } else {
            if (date('A', strtotime($time)) == 'AM' || date('A', strtotime($time)) == "am") {
                $tt = 'Sabah';
            } else {
                $tt = 'Akşam';
            }
        }
        return $tt;
    }

    public function SetDataWorkingTimeDayilyCount($data, $location_id, $type)
    {
        $array = [];
        foreach ($data as $item) {


            $item['time'] = date('h', strtotime($item['time_to'])) . "-" . date('h', strtotime($item['time_from']));

            $locationsWorkTime = LocationsWorkTime::where('location_id', $location_id)->where('work_time_id', $item['id'])->where('work_time_type', $type)->first();

            if ($locationsWorkTime) {
                $orderCount = Orders::whereDate('order_date', Carbon::now())->where('order_type', $type)->where('order_time_id', $item['id'])->count();
                if ($type == 1) {
                    if ($locationsWorkTime['orders_number'] <= $orderCount) {
                        $item['active'] = "0";
                    } else {

                        $item['active'] = "1";
                        array_push($array, $item);
                    }
                } else {
                    if (date('H', strtotime($item['time_from'])) > Carbon::now()->addMinutes(15)->format('H')) {
                        $item['status'] = "1";
                        if ($locationsWorkTime['orders_number'] <= $orderCount) {
                            $item['active'] = "0";
                        } else {

                            $item['active'] = "1";
                            array_push($array, $item);
                        }
                    } else {
                        $item['status'] = "0";
                        $item['active'] = "0";
                    }
                }


            } else {

                $item['active'] = "0";
                $item['status'] = "0";
            }

            unset($item['time_from']);
            unset($item['time_to']);
        }


        return $array;
    }

    public function getTime($time_to, $time_from, $lang)
    {
        if ($lang == 'ar') {

            if (date('A', strtotime($time_to)) == 'AM' || date('A', strtotime($time_to)) == "am") {
                $tt = 'صباحاً';
            } else {
                if (date('H', strtotime($time_to)) == "12") {
                    $tt = 'صباحاً';
                } else {
                    $tt = 'مساءً';
                }
            }
        } else {
            if (date('A', strtotime($time_to)) == 'AM' || date('A', strtotime($time_to)) == "am") {
                $tt = 'Sabah';
            } else {
                if (date('H', strtotime($time_to)) == "12") {
                    $tt = 'Sabah';
                } else {
                    $tt = 'Akşam';
                }
            }
        }
        $time = date('h', strtotime($time_to)) . "-" . date('h', strtotime($time_from)) . ' ' . $tt;
        return $time;
    }

    public function getLanguageNumber($lang)
    {
        switch ($lang) {
            case 'ar':
                return 1;
                break;
            case 'tr':
                return 2;
                break;
            case 'en':
                return 3;
                break;
        }
    }
    public function getHomeAddressName($lang)
    {
        switch ($lang) {
            case 'ar':
                return 'البيت';
                break;
            case 'tr':
                return 'ev';
                break;
            case 'en':
                return 'home';
                break;
        }
    } public function getWorkAddressName($lang)
    {
        switch ($lang) {
            case 'ar':
                return 'العمل';
                break;
            case 'tr':
                return 'iş';
                break;
            case 'en':
                return 'work';
                break;
        }
    }

}
