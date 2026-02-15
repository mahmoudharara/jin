<?php

namespace Modules\API\Providers;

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
        $url = 'http://pazarcp.com/nawa/public/api/send/sms/twilio';
        $fields = array(
            'mobile' => urlencode(ltrim($mobile, '+')),
            'body' => urlencode($text),
        );


        $fields_string = "";
        foreach ($fields as $key => $value) {
            $fields_string .= $key . '=' . $value . '&';
        }
        rtrim($fields_string, '&');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, count($fields));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }

    function sendSMS($appCode, $customer, $type = 1)
    {
        $api_key = 'fe586f1d9b1cf3de37596c7903141beb';
        $app = AppsModel::where('code', $appCode)->first();
        $title = $app->name ?? 'JINA';
        $mobile = $customer->country_code . $customer->mobile;
        if ($type == 0)
            $mobile = $customer->country_code . $customer->new_mobile;

        $text = trans('api_text.verify', ['verify_code' => $customer->verify_code, 'app_name' => $title]);

        $body = array("api_key" => $api_key, "title" => '8507013986', "text" => $text, "sentto" => $mobile);

        if (in_array($customer->country_code, ['+90', '0090', '+962', '00962']))
            return $this->sendRequest('https://www.turkeysms.com.tr/api/v3/gonder/add-content', $body);

        return $this->sendTwilloRequest($mobile, $text);

    }


}
