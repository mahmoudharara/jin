<?php

namespace Modules\API\Http\Controllers;


use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\App;

class APIController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    function response_api($status, $message, $items = null)
    {
        $response = ['status' => $status, 'message' => $message];
        if ($status && isset($items)) {
            $response['item'] = $items;
        } else {
            $response['errors_object'] = $items;
        }
        return response()->json($response);
    }

    public function user()
    {
        if (auth()->guard('user')->check()) {

            return auth()->guard('user')->user();

        } elseif (auth()->guard()->check()) {

            return auth()->guard()->user();
        }
    }

    public function currantUser()
    {
        if (auth('user')->check()) {

            return auth()->guard('user')->user();

        } else  {

            return 0;
        }
    }





}
