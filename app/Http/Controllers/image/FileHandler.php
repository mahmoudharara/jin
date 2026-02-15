<?php

namespace App\Http\Controllers\image;

use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Intervention\Image\ImageManager;
use Intervention\Image\Facades\Image;


class FileHandler  {

    public function download( $id){
//        $path = storage_path('app/image/'.$id);

        $path = storage_path('app/public/reports/orders.xlsx');
//        dd($path);
//        if(!File::exists($path)) abort(404);



        // Download file with custom headers
        return response()->download($path, 'orders', [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'inline; filename="' . 'orders.xlsx' . '"'
        ]);


    }


}
