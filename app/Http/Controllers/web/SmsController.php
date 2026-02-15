<?php

namespace App\Http\Controllers\web;

use App\Customer;
use App\Providers\SMSServiceProvider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class SmsController extends Controller
{
    //
    public function __construct()
    {
        $this->SMS = new SMSServiceProvider();
    }

    public function SMS(){
        return view('Admin.System.sms');
    }

    public function SendModal(Request $request){

        $this->validate($request,[
            'ids' => 'required',
            'msg' => 'required',
        ],[
            'ids.required' => 'يرجى ادخال أرقام الهواتف',
            'msg.required' => 'يرجى ادخال نص الرسالة',
        ]);

        $mobiles = Customer::whereIn('id',$request->ids)->select('mobile')->get();
        //return response()->json($mobiles,200);
        $success = $fail = 0;
        foreach ($mobiles as $mobile) {
            try{
                $smsMessage = urlencode($request->msg);
                $this->SMS->SendSMS($mobile, $smsMessage, 2);
                $success++;
            }catch (\Exception $e){
                $fail++;
            }
        }

        return response()->json("تمت العملية بنجاح ( نجاح $success , فشل $fail )",200);

    }

    public function Send(Request $request){

        $this->validate($request,[
            'sms_mobile' => 'required',
            'sms_text' => 'required',
        ],[
            'sms_mobile.required' => 'يرجى ادخال أرقام الهواتف مفصولة ب ;',
            'sms_text.required' => 'يرجى ادخال نص الرسالة',
        ]);

        $mobiles = explode(';',$request->sms_mobile);
        foreach ($mobiles as $mobile){
            if( strlen(str_replace(' ','',$mobile)) != 11 or substr($mobile,0,2) == '00'){
                return redirect()->back()->with('sms_error','يوجد خطأ في أرقام الهواتف')->withInput();
            }
        }

        //$smsMessage = urlencode(" شكرا لاستخدام تطبيق بازار");
        $success = $fail = 0;
        foreach ($mobiles as $mobile) {
            try{
                $smsMessage = urlencode($request->sms_text);
                $this->SMS->SendSMS($mobile, $smsMessage, 2);
                $success++;
            }catch (\Exception $e){
                $fail++;
            }
        }

        return redirect()->route('system.sms.send')->with('success',"تمت العملية بنجاح ( نجاح $success , فشل $fail )");

    }



    public function SendAjax(Request $request){

        $this->validate($request,[
            'sms_mobile' => 'required',
            'sms_text' => 'required',
        ],[
            'sms_mobile.required' => 'يرجى ادخال أرقام الهواتف مفصولة ب ;',
            'sms_text.required' => 'يرجى ادخال نص الرسالة',
        ]);

        $data = Customer::find($request->sms_mobile);
        $mob =  $data->country_code .$data->mobile;

            try{
                $smsMessage = $request->sms_text;
                
                $this->SMS->sendPublicSMS($mob, $smsMessage);
                return response()->json('1',200);
            }catch (\Exception $e){
                return response()->json('0',400);
            }



    }


}
