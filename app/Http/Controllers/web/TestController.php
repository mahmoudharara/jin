<?php

namespace App\Http\Controllers\web;


use App\Customer;
use App\Items;
use App\Market;
use App\Order;
use App\Units;
use App\StoreItemTransactions;
use App\Http\Controllers\API\APIController;

use App\Orders;
use App\LocationData;
use App\PazarLocations;
use App\OrderItems;
use GuzzleHttp\Client;
use App\ItemsPrice;
use App\Providers\FCMServiceProvider;
use App\Providers\NewFCMServiceProvider;
use http\QueryString;
use http\Url;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Kreait\Firebase;

use Kreait\Firebase\Factory;
use App\Exports\CustomerExport;
use App\Exports\StoreItem;
use Kreait\Firebase\ServiceAccount;

use Kreait\Firebase\Database;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Message;
use Kreait\Firebase\Messaging\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Pusher\Pusher;
use PDF;
use App\Providers\SMSServiceProvider;
use Mike42\Escpos\PrintBuffers\EscposPrintBuffer;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class TestController extends APIController
{

    private $FCM, $SMS, $FCM1;

    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
        $this->FCM1 = new NewFCMServiceProvider(env('FIREBASE_KEY'));
        $this->SMS = new SMSServiceProvider();
    }

    public function index()
    {
//        dd( number_format(1000 ,2));
//        $data = Items::all();
//
//        foreach ($data as $row) {
//            Market::updateOrCreate([
//                'item_id' => $row->id,
//                'category_id' => $row->category_id,
//                'sub_category_id' => $row->sub_category_id,
//            ]);
//        }
//
//        $customer = Customer::all();
//        $dev = "";
//        foreach ($customer as $cus){
//            if($cus->device_token == $dev){
//
//            }
//        }





    }

    public function SMS()
    {
        $c = Customer::all();
        $x = '';
        $arr = [];
        foreach ($c as $a) {
            if ($x == $a->device_token) {
                $arr[] = $a->id;
            }
            $x = $a->device_token;
        }
        return $arr;
    }

    public function EditLocations($type)
    {
        $locations = aa::where('type', $type)->get();
        //return sizeof($locations);
        if (sizeof($locations) > 0) {
            return view('Admin.System..Locations.test', ['locations' => $locations]);
        } else {
            return 0;
        }

    }


    public function test($lat, $lng)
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


    public function Live(Request $request)
    {

    }


    public function GetOrderEdit(Request $request)
    {
        $langs = $request->header('Accept-Language');
        if ($langs == 'ar') {
            $name = 'name_ar';
        } else {
            $name = 'name_tr';
        }
        try {

            $data = Orders::with(['location_data', 'time_data',
                'Items_data'])->where('customer_id', 1)->paginate();
            $now = [];
            $dataPaging = $this->extractPagination($data, 'orders');
            foreach ($dataPaging['orders'] as $item) {
                return date('Y-m-d', strtotime($item['order_date']));

                if (date('Y-m-d', strtotime($item['order_date'])) >= date('Y-m-d') and date('H:i:s', strtotime($item['time_data']['time_to'])) > date('H:i:s')) {
                    $aa = [];
                    foreach ($item['items_data'] as $dd) {
                        $aa[] = [
                            'id' => $dd['item_id'],
                            'image' => json_decode($dd['data'])->image,
                            'name' => json_decode($dd['data'])->$name,
                            'quantity' => $dd['quantity'],
                            'total_price' => $dd['total_price'],
                            'unit' => DB::table('units')->where('id', json_decode($dd['data'])->unit_id)->first()->$name

                        ];
                    }

                    if (json_decode($item['data'])->location->name == 'البيت') {
                        if ($langs != 'ar') {
                            json_decode($item['data'])->location->name = trans('file.home');
                        }
                    } elseif (json_decode($item['data'])->location->name == 'العمل') {
                        json_decode($item['data'])->location->name = trans('file.work');
                    }


                    $now['orders'][] = [
                        'id' => $item['id'],
                        'total' => $item['total'],
                        'date' => $item['order_date'],
                        'location' => json_decode($item['data'])->location->name,
                        'time' => json_decode($item['data'])->time->time_to,//date("G:i",strtotime($item['time_data']['time_from'])).' - '.date("G:i",strtotime($item['time_data']['time_to'])),
                        'items_data' => $aa
                    ];
                }


            }

            if (!isset($now['orders'])) $now['orders'] = null;


            $now['pagination'] = $dataPaging['pagination'];


        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }

        return $this->successResponse('Fetched Successfully', $now);
    }


    /*public function index(Request $request)
    {

        $serviceAccount = ServiceAccount::fromJsonFile(public_path() . '/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())
            ->withServiceAccount($serviceAccount)
            ->create();
        $a = [
            'MessageTitle' => '$GOOG up 1.43% on the day',
            'MessageBody' => '$GOOG gained 11.80 points to close at 835.67, up 1.43% on the day.',
            "MessageLink" => 'http://pazarcp.com/demo/public/files/1545317196.jpg',
            'MessageType' => 1,
            'MessageUrls' => null,
        ];
        $customer = Customer::where('status', 1)->OrderBy('id', 'desc')->get();

         $paylode = [

               "data"=>array(
                 "MessageTitle"=> 'ahmoud',
                 "MessageBody"=> 'hahaahha',
                 "MessageLink" => 'http://pazarcp.com/demo/public/files/1545317196.jpg',
                 'MessageType' => 1,
                 'MessageUrls' => null,

             ),
         ];

       return $this->FCM1->sendToDevices(['cT1mGwM9Ksg:APA91bGMFZ0j4rTR2CMf51c4FUdYGNX0OuVAJwZV4s4zLY0q-7niYozd2hOcmg_aGBMPwWv3nN0vRA0NT9nK-DpS8_YHSjeQp8XwYzvFHDzYMqv-Fwxr31NBwyiTQzQmOm9GtXgX9Ol_'],$paylode);



        $paylode = [

            "data" => array(
                "MessageTitle" => 'ahmoud',
                "MessageBody" => 'hahaahha',
                "MessageLink" => 'http://pazarcp.com/demo/public/files/1545317196.jpg',
                'MessageType' => 1,
                'MessageUrls' => null,

            ),
        ];
        $sms = file_get_contents('http://www.hotsms.ps/getbalance.php?user_name=pazar&user_pass=4061561');
        return $sms;//$this->FCM1->sendToDevices($customer->pluck('device_token')->all(), $paylode);

    }*/
    public function testprint()
    {

        try {
            $connector = new WindowsPrintConnector("BIXOLON SRP-350II");
            $printer = new Printer($connector);
            $printer->text("Hello World!\n");
            $printer->setColor(Printer::COLOR_2);
            $printer->text('Default color again?!');
            $printer->text("Default color again?!\n");

            $printer->cut();
            $printer->close();
            return response()->json($printer);
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    public function export()
    {
//         dd(new CustomerExport()) ;

        return Excel::download(new StoreItem(), 'StoreItemNoPrice.xlsx');


    }

    public function testUpdate()
    {

 $customers = Customer::all();
 foreach ($customers as $customer){
     $customer->update(['mobile'=>ltrim($customer->mobile, '0')]);
 }

    }

    public function addAreaPric()
    {
        $items = Items::orderBy('id', 'desc')->get();
        foreach ($items as $item) {
//          $itemPrice1 =   new ItemsPrice;
//            $itemPrice1->item_id= $item->id;
//            $itemPrice1->location_id= 5;
//            $itemPrice1->price= $item->price;
//            $itemPrice1->discount_price= $item->discount_price;
//            $itemPrice1->save();
//            $itemPrice2 =   new ItemsPrice;
//            $itemPrice2->item_id= $item->id;
//            $itemPrice2->location_id= 6;
//            $itemPrice2->price= $item->price;
//            $itemPrice2->discount_price= $item->discount_price;
//            $itemPrice2->save();

        }
    }

    public function orderUpdateSatat()
    {
//        $items = Orders::orderBy('id', 'desc')->get();
//        foreach ($items as $item){
//
//            $obj = Orders::find($item->id);
//            $obj->delivery_status = 3;
//
//            $obj->save();
//
//        }
        dd("done");
    }

    public function testSms()
    {
        $client = new Client();
//        $response = $client->request('get', "http://www.hotsms.ps/sendbulksms.php?user_name=".env('SMS_USERNAME')."&user_pass=".env('SMS_PASS')."&sender=".env('SMS_SENDER')."&mobile=905523621087"."&type=2"."&text=1111", [
//        ]);
        $res = $client->request('POST', "www.hotsms.ps/sendbulksms.php?user_name=SnapDelivry&user_pass=9847743&sender=SnapDelivry&mobile=905523621087&type=0&text=111", []);

        echo json_encode($res);
//      $dd=   file_get_contents("http://www.hotsms.ps/sendbulksms.php?user_name=".env('SMS_USERNAME')."&user_pass=".env('SMS_PASS')."&sender=".env('SMS_SENDER')."&mobile=905523621087"."&type=2"."&text=1111");
//    echo $dd;
    }

    public function iOS()
    {

//dd(url('ck.pem'));

        $deviceToken = "87f627b4176c4a0b22285fd587d3f2016cc2afe48e22e7fcdce3a23dedc98f37";
        $data = array(
            'mtitle' => 'Test push notification title',
            'mdesc' => 'Test push notification body',
        );


        $ctx = stream_context_create();

        // ck.pem is your certificate file

        stream_context_set_option($ctx, 'ssl', 'local_cert', url('ck.pem'));

        stream_context_set_option($ctx, 'ssl', 'passphrase', '1234');


        // Open a connection to the APNS server

        $fp = stream_socket_client(

            'ssl://gateway.sandbox.push.apple.com:2195', $err,

            $errstr, 60, '', $ctx);


        if (!$fp)

            exit("Failed to connect: $err $errstr" . PHP_EOL);


        // Create the payload body

        $body['aps'] = array(

            'alert' => array(

                'title' => $data['mtitle'],

                'body' => $data['mdesc'],

            ),

            'sound' => 'default'

        );


        // Encode the payload as JSON

        $payload = json_encode($body);


        // Build the binary notification

        $msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;


        // Send it to the server

        $result = fwrite($fp, $msg, strlen($msg));


        // Close the connection to the server

        fclose($fp);


        if (!$result)

            return 'Message not delivered' . PHP_EOL;

        else

            return 'Message successfully delivered' . PHP_EOL;


    }

    public function iOS2()
    {
        $deviceToken = '87f627b4176c4a0b22285fd587d3f2016cc2afe48e22e7fcdce3a23dedc98f37';
        $passphrase = '1234';
        $message = 'My first push notification!';

        ////////////////////////////////////////////////////////////////////////////////

        $ctx =  stream_context_create([
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false
            ]
        ]);
        stream_context_set_option($ctx, 'ssl', 'local_cert',  url('ck.pem'));
        stream_context_set_option($ctx, 'ssl', 'passphrase', $passphrase);

//        xdebug_break();
        // Open a connection to the APNS server
        $fp = stream_socket_client(
            'ssl://gateway.sandbox.push.apple.com:2195', $err,
            $errstr, 60, STREAM_CLIENT_CONNECT|STREAM_CLIENT_PERSISTENT, $ctx);

        if (!$fp)
            exit("Failed to connect: $err $errstr" . PHP_EOL);

        echo 'Connected to APNS' . PHP_EOL;

        // Create the payload body
        $body['aps'] = array(
            'alert' => $message,
            'sound' => 'default'
        );

        // Encode the payload as JSON
        $payload = json_encode($body);

        // Build the binary notification
        $msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;

        // Send it to the server
        $result = fwrite($fp, $msg, strlen($msg));

        if (!$result)
            echo 'Message not delivered' . PHP_EOL;
        else
            echo 'Message successfully delivered' . PHP_EOL;

        // Close the connection to the server
        fclose($fp);
    }



    public function addTrans()
    {
        $array = [];
        $items = Items::all();
        foreach ($items as $item) {
        $wared = StoreItemTransactions::where('item_id', $item->id)->whereHas('transactions', function ($query)  {
            $query->where('type', 2);
        })->where('location_id', 5)->sum('amount');
        $sader = StoreItemTransactions::where('item_id', $item->id)->whereHas('transactions', function ($query)  {
            $query->where('type', 1);
        })->where('location_id', 5)->sum('amount');
        $remind = $wared - $sader;
        if($remind < 0 ){
         array_push($array , $item->id)   ;
        }

        }
        return $array
;//        foreach ($items as $item) {
//          $itemPrice1 =   new StoreItemTransactions;
//            $itemPrice1->item_id= $item->id;
//            $itemPrice1->location_id= 5;
//            $itemPrice1->price= 0;
//            $itemPrice1->transaction_type_id= 4;
//            $itemPrice1->amount= $item->quantity;
//            $itemPrice1->save();
//
//
//        }
    }

}
