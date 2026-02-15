<?php

namespace App\Http\Controllers\image;


use Illuminate\Http\Request;
use App\Logic\ImageRepository;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Input;
use App\Image;
use App\Http\Controllers\Controller;

class UploadImageController extends Controller
{
    public function upload_image()
    {
        $photo = $request->all();
        $image = new ImageRepository();
        $response = $image->upload($photo, 'image');
        return $response;
    }
}
