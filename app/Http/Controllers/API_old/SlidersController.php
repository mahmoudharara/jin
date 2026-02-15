<?php

namespace App\Http\Controllers\API;

use App\Country;
use App\Items;
use App\Repositories\Category\ICategoryRepository;
use App\Sliders;
use App\AppsModel;
use Illuminate\Http\Request;


class SlidersController extends APIController
{
    //

    public function __construct()
    {
        //$this->middleware('API');
    }
    public function index(Request $request)
    {
        $langs = $request->header('Accept-Language');
        $sliders = Sliders::where('country_id',$request->country_id)->where('active',1);
        $country = Country::where('id', $request->country_id)->first();
        try {
            if($sliders){
                if($langs == $country->p_lang){
                    $data =$sliders->pluck('image_ar');
                }else{
                    $data =$sliders->pluck('image_tr');
                }

                return $this->successResponse('Fetched Successfully', $data);
            }else{
                return $this->failedResponse('Error code app');


            }

        } catch (\Exception $exception) {
            return $this->internalErrorResponse($exception);
        }


    }



}
