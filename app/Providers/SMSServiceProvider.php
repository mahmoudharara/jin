<?php

namespace App\Providers;

use App\Country;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use App\Customer;
use App\AppsModel;
use App\AppsCountry;
use App\CustomerSMS;

class SMSServiceProvider extends ServiceProvider
{
    public function __construct()
    {
    }


    function sendPublicSMS($mobile, $text)
    {

        $api_key = 'fe586f1d9b1cf3de37596c7903141beb';

        $sentto = $mobile;
        $body = array("api_key" => $api_key, "title" => 'jina', "text" => $text, "sentto" => $sentto);

        return $this->sendRequest('https://www.turkeysms.com.tr/api/v2/gonder/add-content', $body);


    }

//
//    public function SendSMS($mobile, $message, $type)
//    {
//        $messegeDecode = urlencode($message);
////        $endpoint = file_get_contents("http://www.hotsms.ps/sendbulksms.php?user_name=" . env('SMS_USERNAME') . "&user_pass=" . env('SMS_PASS') . "&sender=" . env('SMS_SENDER') . "&mobile=9" . $mobile . "&type=" . $type . "&text=" . $messegeDecode . "");
////        dd($endpoint);
////        if ($endpoint != "1001") {
////                    $api_key = 'fe586f1d9b1cf3de37596c7903141beb';                                             //Ø¶Ø¹ Ø§Ù„Ù…ÙØªØ§Ø­ Ø§Ù„Ø®Ø§Øµ Ø¨Ùƒ Ø§Ù„Ù…ÙˆØ¬ÙˆØ¯ Ø¨Ø­Ø³Ø§Ø¨Ùƒ Ù‡Ù†Ø§
////        $title = '8507013986';                                 //Ø¶Ø¹ Ø¹Ù†ÙˆØ§Ù† Ø§Ù„Ø§Ø±Ø³Ø§Ù„ Ù‡Ù†Ø§ .. ÙŠØ¬Ø¨ Ø§Ù† ÙŠÙƒÙˆÙ† ÙØ¹Ø§Ù„ ÙÙŠ Ø­Ø³Ø§Ø¨Ùƒ
////        $text = $message;                         //Ù…Ø­ØªÙˆÙ‰ Ø§Ù„Ø±Ø³Ø§Ù„Ø© Ø§Ù„Ù†ØµÙŠØ© Ù‡Ù†Ø§
////        $sentto = $mobile;                         //Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¨Ø§ÙŠÙ„ Ø§Ù„Ù…Ø³ØªÙ„Ù… Ù„Ù„Ø±Ø³Ø§Ù„Ø©
////        $body = array("api_key" => $api_key, "title" => $title, "text" => $text, "sentto" => $sentto);
////         $this->sendRequestSms("https://www.turkeysms.com.tr/api/v1/gonder/add-content", $body);
////
////        }
//        $api_key = 'fe586f1d9b1cf3de37596c7903141beb';                                             //Ø¶Ø¹ Ø§Ù„Ù…ÙØªØ§Ø­ Ø§Ù„Ø®Ø§Øµ Ø¨Ùƒ Ø§Ù„Ù…ÙˆØ¬ÙˆØ¯ Ø¨Ø­Ø³Ø§Ø¨Ùƒ Ù‡Ù†Ø§
//        $title = '8507013986';                                 //Ø¶Ø¹ Ø¹Ù†ÙˆØ§Ù† Ø§Ù„Ø§Ø±Ø³Ø§Ù„ Ù‡Ù†Ø§ .. ÙŠØ¬Ø¨ Ø§Ù† ÙŠÙƒÙˆÙ† ÙØ¹Ø§Ù„ ÙÙŠ Ø­Ø³Ø§Ø¨Ùƒ
//        $text = $message;                         //Ù…Ø­ØªÙˆÙ‰ Ø§Ù„Ø±Ø³Ø§Ù„Ø© Ø§Ù„Ù†ØµÙŠØ© Ù‡Ù†Ø§
//        $sentto = $mobile;                         //Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¨Ø§ÙŠÙ„ Ø§Ù„Ù…Ø³ØªÙ„Ù… Ù„Ù„Ø±Ø³Ø§Ù„Ø©
//        $body = array("api_key" => $api_key, "title" => $title, "text" => $text, "sentto" => $sentto);
//          $this->sendRequestSms("https://www.turkeysms.com.tr/api/v1/gonder/add-content", $body);
////         json_decode($result,true);
//
////        if ($result['success']=="ok"){
////            echo "Good request";
////        }else{
////            echo "Bad request";
////        }
//
////        return json_encode($result);
//
//    }
//
//    function sendRequestSms($site, $data)
//    {
//        $json = json_encode($data);
//        $ch = curl_init($site);
//        $header = array('Content-Type: application/json');
//        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
//        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//        curl_setopt($ch, CURLOPT_POST, 1);
//        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//        curl_exec($ch);
//        curl_close($ch);
//
//    }


    function sendRequest($site, $data)
    {
        $json = json_encode($data);
        $ch = curl_init($site);
        $header = array('Content-Type: application/json');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }

    function sendTwilloRequest($mobile, $text)
    {
        $json = [
            'mobile' => ltrim($mobile, '+'),
            'body' => $text
        ];

        $url = 'http://pazarcp.com/nawa/public/api/send/sms/twilio';
        $fields = array(
            'mobile' => urlencode(ltrim($mobile, '+')),
            'body' => urlencode($text),
        );

//url-ify the data for the POST
        $fields_string = "";
        foreach ($fields as $key => $value) {
            $fields_string .= $key . '=' . $value . '&';
        }
        rtrim($fields_string, '&');

//open connection
        $ch = curl_init();

//set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, count($fields));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//execute post
        $result = curl_exec($ch);

//close connection
        curl_close($ch);

        return $result;
    }

    function sendSMS($appCode, $customer, $text, $type)
    {


        $cu = Customer::where('id', $customer)->first();
        if ($type == 0) {
            $mobile = $cu->country_code . $cu->new_mobile;

        } else {
            $mobile = $cu->country_code . $cu->mobile;

        }


        $title = 'Jina';
        $titleText = 'Jina';
//        $appCode = $request->header('App-Code');
        $appp = AppsModel::where('code', $appCode)->first();


        if ($appp) {
            $title = $appp->name;
            $titleText = $appp->name;
        }

        $api_key = 'fe586f1d9b1cf3de37596c7903141beb';

        //$text =  ' welcome to '.$titleText.'! Verification code : ' .$text;

        if ($cu->lang == 1) {

            $text = ' Ù…Ø±Ø­Ø¨Ø§ ÙÙŠ ' . $titleText . '! Ø±Ù…Ø² Ø§Ù„ØªØ­Ù‚Ù‚ : ' . $text;

        } elseif ($cu->lang == 2) {
            //tr
            if ($appCode == '15870364317') {
                $text = " KolayTIK'a HOÅžGELDÄ°NÄ°ZDoÄŸrulama Kodu: " . $text;

            } else {
                $text = ' HoÅŸgeldiniz ' . $titleText . '! DoÄŸrulama kodu : ' . $text;

            }

        } else {
            //En
            $text = ' welcome to ' . $titleText . '! Verification code : ' . $text;

        }


        $sentto = $mobile;
        $body = array("api_key" => $api_key, "title" => '8507013986', "text" => $text, "sentto" => $sentto);


        $count = CustomerSMS::where('customer_id', $cu->id)->where('mobile', $mobile)
            ->where('sms_date', date('Y-m-d'))->count();


        if ($count < 30) {
            $obj = new CustomerSMS();
            $obj->customer_id = $cu->id;
            $obj->mobile = $mobile;
            $obj->sms_date = date('Y-m-d');
            $obj->save();

            //  return $this->sendTwilloRequest($mobile,$text);
            if (in_array($cu->country_code, ['+90', '0090', '+962', '00962']))
                return $this->sendRequest('https://www.turkeysms.com.tr/api/v2/gonder/add-content', $body);

                return $this->sendTwilloRequest($mobile, $text);

            }


        }

        function sendSMS_old($appCode, $customer, $text, $type)
        {


            $cu = Customer::where('id', $customer)->first();
            if ($type == 0) {
                $mobile = $cu->country_code . $cu->new_mobile;

            } else {
                $mobile = $cu->country_code . $cu->mobile;

            }

            $title = 'Jina';
            $titleText = 'Jina';
//        $appCode = $request->header('App-Code');
            $appp = AppsModel::where('code', $appCode)->first();

            if ($cu->country_code == '+90' || $cu->country_code == '0090') {
                $title = '8507013986';
                $titleText = 'Jina';
            }

            if ($appp) {
                if ($appp->code == 15869594323) {
                    $title = 'Meera';
                    $titleText = 'Meera';
                }
            }


            $api_key = 'fe586f1d9b1cf3de37596c7903141beb';                                             //Ø¶Ø¹ Ø§Ù„Ù…ÙØªØ§Ø­ Ø§Ù„Ø®Ø§Øµ Ø¨Ùƒ Ø§Ù„Ù…ÙˆØ¬ÙˆØ¯ Ø¨Ø­Ø³Ø§Ø¨Ùƒ Ù‡Ù†Ø§
            $text = ' Ù…Ø±Ø­Ø¨Ø§ ÙÙŠ ' . $titleText . '! Ø±Ù…Ø² Ø§Ù„ØªØ­Ù‚Ù‚ : ' . $text;
            $sentto = $mobile;                        //Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¨Ø§ÙŠÙ„ Ø§Ù„Ù…Ø³ØªÙ„Ù… Ù„Ù„Ø±Ø³Ø§Ù„Ø©
            $body = array("api_key" => $api_key, "title" => $title, "text" => $text, "sentto" => $sentto);


            $count = CustomerSMS::where('customer_id', $cu->id)->where('mobile', $mobile)
                ->where('sms_date', date('Y-m-d'))->count();

            if ($count < 30) {
                $obj = new CustomerSMS();
                $obj->customer_id = $cu->id;
                $obj->mobile = $mobile;
                $obj->sms_date = date('Y-m-d');
                $obj->save();
                return $this->sendRequest('https://www.turkeysms.com.tr/api/v2/gonder/add-content', $body);
            }


        }


//    function sendSMSText($mobile,$text){
//
//        $cu = Customer::where('id',$customer)->first();
//        if($type == 0){
//            $mobile = $cu->country_code.$cu->new_mobile;
//
//        }else{
//            $mobile = $cu->country_code.$cu->mobile;
//
//        }
//        $appp = AppsModel::where('id',AppsCountry::where('country_id',$cu->country_id)->first()->apps_id)->first();
//        if($appp->code == 158566684314){
//            $title = 'Jina';
//
//        }elseif($appp->code == 15869594323){
//            //dd('Meera');
//            $title = 'Meera';
//            $text =  ' Ù…Ø±Ø­Ø¨Ø§ ÙÙŠ Ù…ÙŠØ±Ø§! Ø±Ù…Ø² Ø§Ù„ØªØ­Ù‚Ù‚ : ' .$text;
//        }
//
//        if(in_array($title,['Jina','Meera'])){
//            $api_key = 'fe586f1d9b1cf3de37596c7903141beb';                                             //Ø¶Ø¹ Ø§Ù„Ù…ÙØªØ§Ø­ Ø§Ù„Ø®Ø§Øµ Ø¨Ùƒ Ø§Ù„Ù…ÙˆØ¬ÙˆØ¯ Ø¨Ø­Ø³Ø§Ø¨Ùƒ Ù‡Ù†Ø§
//            $text =  ' Ù…Ø±Ø­Ø¨Ø§ ÙÙŠ '.$appp->name.'! Ø±Ù…Ø² Ø§Ù„ØªØ­Ù‚Ù‚ : ' .$text;
//            $sentto = $mobile;                        //Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¨Ø§ÙŠÙ„ Ø§Ù„Ù…Ø³ØªÙ„Ù… Ù„Ù„Ø±Ø³Ø§Ù„Ø©
//            $body = array("api_key" => $api_key, "title" => $title, "text" => $text, "sentto" => $sentto);
//
//            return $this->sendRequest('https://www.turkeysms.com.tr/api/uluslararasi-mesaj/add-content', $body);
//
//        }
//
//    }

    }
