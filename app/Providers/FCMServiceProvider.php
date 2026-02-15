<?php

namespace App\Providers;

use App\Order;
use App\Orders;
use App\Customer;
use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;

class FCMServiceProvider extends ServiceProvider
{
    public function __construct(){}

    public function SendAjaxOrderStatus($id,$status)
    {
        $data = Orders::find($id);
        $cc = Customer::find($data->customer_id);
        dd($cc->lang);
        if($cc->lang == 1){
            $ts1 = "جاري تحضير الطلبية رقم";
            $ts2 = "جاري توصيل الطلبية رقم";
            $ts3 = "تم توصيل الطلبية رقم";
        }else{
            $ts1 = "Sipariş hazırlanıyor numara";
            $ts2 = "Sipariş teslim ediliyor numara";
            $ts3 = "Sipariş teslim edildi numara";
        }

        $images = null;
        if($status == 1){
            $title = $ts1." ".$data->id;
            $body = $ts1." ".$data->id;
        }elseif($status == 2){
            $title = $ts2." ".$data->id;
            $body = $ts2." ".$data->id;
        }else{
            $title = $ts3." ".$data->id;
            $body = $ts3." ".$data->id;
        }

        $notfication = [
            "MessageTitle" => $title,
            "MessageBody" => $body,
            "MessageLink" =>  null,
//            "MessageLink" => "https://www.shaw.ca/uploadedImages/Television/Shaw_Go/TSN/tablet-screen1.jpg",
            'MessageType' => 7,
            'MessageUrls' => null,
            'MessageCategoryId' => 0,
            'MessageItemId' => 0,
            'Position' => 0,
        ];

//        $paylodeIOS = [
//            'notification' => [
//                'title' => $title,
//                'body' => $body,
//            ],
//            'apns' => [
//                'headers' => [
//                    'apns-priority' => '10',
//                ],
//                'payload' => [
//                    'aps' => [
//                        'alert' => [
//                            'title' => '',
//                            'body' => $body,
//                        ],
//                        'badge' => 0,
//                        "mutable-content" => 1,
//                        "category" => "myNotificationCategory",
//                    ],
//                    'MessageType' => $request->type,
//                    'MessageUrls' => $request->type == 4 ? $request->url : null,
//                    'MessageCategoryId' => $request->type == 6 ? $category : 0,
//                    'MessageItemId' => $request->type == 5 ? $item_id : 0,
//                    'pic_url' => !is_null($images) ? url('image/' . $images) : null,
//                    'Position' =>$position,
//                ],
//            ],
//        ];

        $paylodeIOS = array(
            'title' => $title,
            'text' => $body,
            "mutable-content" => 1,
            'sound' => 'default',
            'badge' => 0,
            'MessageType' => 1,
            'MessageUrls' =>  '0',
            'MessageCategoryId' =>  '0',
            'MessageItemId' =>  '0',
            'pic_url' =>  null,
            'Position' => 0,
            'large_icon' => 'https://cdn4.iconfinder.com/data/icons/iconsimple-logotypes/512/github-512.png',
            'apns' => [
                'headers' => [
                    'apns-priority' => '10',
                ],
                "mutable-content" => 1,
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => '',
                            'body' => $body,
                        ],
                        'badge' => 0,
                        "mutable-content" => 1,
                        "category" => "myNotificationCategory",
                    ],
                    'MessageType' => 7,
                    'MessageUrls' =>  null,
                    'MessageCategoryId' =>  0,
                    'MessageItemId' => 0,
                    'pic_url' => null,
                    'Position' =>0,
                ],
            ],

        );

        $id_customers = $data->customer_id;
        $id_customers = explode(',', $id_customers);

        $ios_id = Customer::whereIn('id', $id_customers)->where('type', 2)->pluck('device_token')->toArray();
        $android_id = Customer::whereIn('id', $id_customers)->where('type', 1)->pluck('device_token')->toArray();
//        dd($ios_id);

        $notfication2 = [
            "title_ar" => $title,
            "title_tr" => $title,
            "body" => $body,
            "image" => url('image/' . $images) ,
            'type' => 7,
            'url' => null,
            'category_id' => 0,
            'item_id' => 0,
            'position' => 0,

        ];
        $ids =[];
        try {
            if (!empty($android_id)){
                $this->sendTestNotify($notfication, $android_id, 1);

            }

            if (!empty($ios_id)){
                $this->sendTestNotify($paylodeIOS, $ios_id, 2);

            }

            for ($x = 0; $x < count($id_customers); $x++) {
                $array[] = [
                    'customer_id' => $id_customers[$x],
                    'data' => json_encode($notfication2),
                ];
            }
            CustomerNotification::insert($array);

        } catch (\Exception $e) {
            return $e->getMessage();
        }


        return response()->json('1', 200);

    }

    public function SendFCM($deviceToken,$title,$body){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())
            ->withServiceAccount($serviceAccount)
            ->create();
         $firebase->getMessaging()->send([
            'token' => $deviceToken,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],

        ]);
    }

    public function SendIOSFCM($deviceTokens,$t,$b,$type,$img,$url){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())
            ->withServiceAccount($serviceAccount)
            ->create();

        foreach ($deviceTokens as $device){
            try{
                $firebase->getMessaging()->send([
                    'topic' => 'my-topic',
                    // 'condition' => "'TopicA' in topics && ('TopicB' in topics || 'TopicC' in topics)",
                    'token' => $device, //'fVEPiOmtyr4:APA91bEUPjKx1E2_T7Dz294LPWRAF2YSxQTkH4LyL8WSC3jI1MLfhp6B5YeO8bHY_sdHOetmXaJnN4EUYQ0HTQ1NTZMCwERMeFARewDX9A_ftYNBoCz1t00RkesnDuzNofi4StbK91tl',
                    'notification' => [
                        'title' => $t,
                        'body' => $b,
                    ],
                    'apns' => [
                        'headers' => [
                            'apns-priority' => '10',
                        ],
                        'payload' => [
                            'aps' => [
                                'alert' => [
                                    'title' => '',
                                    'body' => $b,
                                ],
                                'badge' => 0,
                                "mutable-content"=>1,
                                "category"=>"myNotificationCategory",
                            ],
                            'MessageType' => $type,
                            'MessageUrls' => $url,
                            'pic_url' => $img,
                        ],
                    ],

                ]);
            }catch (\Exception $e){

            }

        }

    }


    public function Update($id,$total){

        try{
            $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
            $firebase = (new Factory())->withServiceAccount($serviceAccount)
                //->withDatabaseUri('https://pazar-4dc91.firebaseio.com/customer')
                ->create();



            $db = $firebase->getDatabase();
            //$newPostKey = $db->getReference('customer')->push()->getKey();

            $updates = [
                'data'.$id.'/id' => $id,
                'data'.$id.'/total' => $total,
                'data'.$id.'/status' => 1,
            ];

            return $db->getReference('customer') // this is the root reference
            ->update($updates);
        }catch (\Exception $e){

        }


        /*$newKey = $db->getReference('customer')->getChild($id)->getKey();
        $updates = [
            'posts/'.$newKey => $postData,
            'user-posts/'.$id.'/'.$newKey => $postData,
        ];

       return $db->getReference('customer') // this is the root reference
       ->update($updates);*/


    }

    public function closeDiff($time = null){
//        date_default_timezone_set('Europe/Istanbul');
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            //->withDatabaseUri('https://pazar-4dc91.firebaseio.com/customer')
            ->create();

        $db = $firebase->getDatabase();
        //$newPostKey = $db->getReference('customer')->push()->getKey();

        if(is_null($time)){
            $updates = [
                'remain_time' => '00:00',
            ];

            $db->getReference('app') // this is the root reference
            ->update($updates);
        }else{
            $date1 = date('Y-m-d H:i:s');
            $date2 = date('Y-m-d H:i:s',strtotime($time));

            $date1Timestamp = strtotime($date1);
            $date2Timestamp = strtotime($date2);

            //Calculate the difference.
            $difference = $date2Timestamp - $date1Timestamp;

            $time = date('H:i',strtotime(date('H:i',$difference)." -2 hour"));

            $updates = [
                'remain_time' => $time,
            ];

            $db->getReference('app') // this is the root reference
            ->update($updates);
        }


    }


    public function closeApp($status){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            //->withDatabaseUri('https://pazar-4dc91.firebaseio.com/customer')
            ->create();



        $db = $firebase->getDatabase();
        //$newPostKey = $db->getReference('customer')->push()->getKey();

        $updates = [
            'status' => $status,
        ];

        $db->getReference('app') // this is the root reference
        ->update($updates);


    }

    public function closeCart($status){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            //->withDatabaseUri('https://pazar-4dc91.firebaseio.com/customer')
            ->create();



        $db = $firebase->getDatabase();
        //$newPostKey = $db->getReference('customer')->push()->getKey();

        $updates = [
            'cart_status' => $status,
        ];

        $db->getReference('app') // this is the root reference
        ->update($updates);

        /*$newKey = $db->getReference('customer')->getChild($id)->getKey();
        $updates = [
            'posts/'.$newKey => $postData,
            'user-posts/'.$id.'/'.$newKey => $postData,
        ];

       return $db->getReference('customer') // this is the root reference
       ->update($updates);*/


    }


    public function SendFCMNotfication($deviceToken,$title,$body,$url,$status){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())
            ->withServiceAccount($serviceAccount)
            ->create();
        $firebase->getMessaging()->send([
            'token' => $deviceToken,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'url' => $url,
                'status' => $status
            ],

        ]);
    }


    public function ChangeCustomerStatus($id,$status){
        // 1 Active
        // 2 Dis active
        //3 Delete

        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            ->create();

        $db = $firebase->getDatabase();

        $updates = [
            'data'.$id.'/id' => $id,
            'data'.$id.'/status' => $status
        ];

        $db->getReference('customer_status') // this is the root reference
        ->update($updates);

    }

    public function ChangeSocial($fb,$tw,$yt,$wt){
        // 1 Active
        // 2 Dis active
        //3 Delete

        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            ->create();

        $db = $firebase->getDatabase();

        $updates = [
            'fb' => $fb,
            'tw' => $tw,
            'yt' => $yt,
            'wt' => $wt,
        ];

        $db->getReference('social') // this is the root reference
        ->update($updates);

    }

    public function closeApps($s,$image,$old){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            //->withDatabaseUri('https://pazar-4dc91.firebaseio.com/customer')
            ->create();



        $db = $firebase->getDatabase();
        //$newPostKey = $db->getReference('customer')->push()->getKey();

        if(is_null($image)){
            $updates = [
                //'close_app' => 0,
                'status' => $s,
                'image' => $old,
            ];
        }else{
            $updates = [
                //'close_app' => 0,
                'status' => $s,
                'image' => env('Upload_URL').$image,
            ];
        }


        $db->getReference('Close') // this is the root reference
        ->update($updates);


    }
    public function addOrder($id){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            ->create();

        $db = $firebase->getDatabase();

        $db->getReference('orders/'.$id)->set([
            'delivery_status' =>0,
        ]);

    }
    public function updateStateOrder($id,$delivery_status){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            ->create();

        $db = $firebase->getDatabase();
        $updates = [
            //'close_app' => 0,
            'delivery_status' => $delivery_status,

        ];
        $db->getReference('orders/'.$id)->update($updates);

    }


    public function ChangeLocation($data,$id,$status = 0){
        // 1 Active
        // 2 Dis active
        //3 Delete

        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            ->create();

        $db = $firebase->getDatabase();

        usort($data, function($a, $b) {
            return $a['status'] <=> $b['status'];
        });
        if($status == 0){
            $updates = [
                'area_'.$id => $data

            ];
        }else{
            $updates = [
                'area_'.$id => null

            ];
        }


        //$db->getReference('Locations') // this is the root reference
        $db->getReference('Delivery_price') // this is the root reference
        ->update($updates);

    }

    public function closeAppsNew($data,$id){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            //->withDatabaseUri('https://pazar-4dc91.firebaseio.com/customer')
            ->create();



        $db = $firebase->getDatabase();
        //$newPostKey = $db->getReference('customer')->push()->getKey();

        $updates = [
            'data_'.$id => $data,
        ];

        $db->getReference('countries_close') // this is the root reference
        ->update($updates);


    }

    public function closeAppsNewByVersion($data,$id){
        $serviceAccount = ServiceAccount::fromJsonFile(public_path().'/firebase/pazar-4dc91-firebase-adminsdk-9gz3l-f2d79d21bb.json');
        $firebase = (new Factory())->withServiceAccount($serviceAccount)
            //->withDatabaseUri('https://pazar-4dc91.firebaseio.com/customer')
            ->create();



        $db = $firebase->getDatabase();
        //$newPostKey = $db->getReference('customer')->push()->getKey();
        $js = null;

        foreach ($data as $row){
            if($row['virsion'] and !empty($row['virsion'])){
                $js[$row['virsion']] = [

                        'image' => $row['image'],
                        'link' => $row['link'],
                        'status' => $row['status']

                ];
            }
        }
        //dd($js->toArray());
        //return $js;
        $updates = [$id => $js];


        $db->getReference('versions_close') // this is the root reference
        ->update($updates);


    }

}
