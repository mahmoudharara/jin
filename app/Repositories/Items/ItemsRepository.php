<?php

namespace App\Repositories\Items;

use App\Customer;
use App\CustomerNotification;
use App\Items;
use App\Market;
use App\Providers\FCMServiceProvider;
use App\Providers\NewFCMServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\ImageOptimizer\OptimizerChain;
use Spatie\ImageOptimizer\OptimizerChainFactory;
use Spatie\ImageOptimizer\Optimizers\Jpegoptim;
use Spatie\ImageOptimizer\Optimizers\Pngquant;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;
use Intervention\Image\Facades\Image;

class ItemsRepository implements IItemsRepository
{

    private $FCM;
    private $NewFCM;

    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
        $this->NewFCM = new NewFCMServiceProvider(env('FIREBASE_KEY'));
    }

    public function index1($active)
    {
        // TODO: Implement index() method.
        if ($active == 1) {
            return Items::with('features_data')
                ->where('country_id', auth()->user()->current_country)
                ->OrderBy('ordered', 'asc')->get();
        } elseif ($active == 2) {
            return Items::with('features_data')->where('active', 1)
                ->where('country_id', auth()->user()->current_country)
                ->OrderBy('ordered', 'asc')->get();
        } else {
            return Items::with('features_data')->where('active', 0)
                ->where('country_id', auth()->user()->current_country)
                ->OrderBy('ordered', 'asc')->get();
        }


    }

    public function index()
    {
        // TODO: Implement index() method.

        return Items::with('features_data')->where('active', 1)
            ->where('country_id', auth()->user()->current_country)
            ->OrderBy('ordered', 'asc')->get();

    }

    public function indexNotActive()
    {
        // TODO: Implement index() method.

        return Items::with('features_data')->where('active', 0)
            ->where('country_id', auth()->user()->current_country)
            ->OrderBy('ordered', 'asc')->get();

    }

    public function market($category_id)
    {
        // TODO: Implement index() method.

        return Items::with('features_data')->where('category_id', $category_id)
            ->where('country_id', auth()->user()->current_country)
            ->OrderBy('ordered', 'asc')->get();
    }

    public function market2($category_id)
    {
        // TODO: Implement index() method.
        $market = Market::where('category_id', $category_id)->pluck('item_id')->toArray();
        return Items::with('features_data')->where('category_id', $category_id)
            ->where('country_id', auth()->user()->current_country)
            ->orWhere(function ($query) use ($category_id, $market) {
                $query->whereIn('id', $market)->where('category_id', '!=', $category_id);

            })->OrderBy('ordered', 'asc')->get();
    }

    public function market3($category_id, $s_type)
    {
        // TODO: Implement index() method.
        $market = Market::where('category_id', $category_id)->pluck('item_id')->toArray();

        return Items::with('features_data')->where('category_id', $category_id)
            ->where('country_id', auth()->user()->current_country)
            ->orWhere(function ($query) use ($category_id, $market) {
                $query->whereIn('id', $market)->where('category_id', '!=', $category_id);

            })
            ->OrderBy('ordered', 'asc')->get();


    }

    public function store($request)
    {
        // TODO: Implement store() method.

        $obj = new Items();
        $obj->name_ar = $request->name_ar ? $request->name_ar : '';
        $obj->name_tr = $request->name_tr ? $request->name_tr : '';

        $obj->category_id = $request->category_id;

        $obj->brands_id = $request->brands_id;

        $obj->unit_id = 1;
        //->where('country_id',auth()->user()->current_country)
        $obj->country_id = auth()->user()->current_country;
        $obj->feature_id = $request->feature_id;
        $obj->unit_name_ar = $request->unit_name_ar;
        $obj->unit_name_tr = $request->unit_name_tr;
        $obj->details_ar = $request->details_ar;
        $obj->details_tr = $request->details_tr;
        if ($request->limitStoreBuy) {
            $obj->limit_store_buy = $request->limitStoreBuy;
        }
        $obj->barcode = $request->barcode;
        $obj->keyword = $request->keyword;
        $obj->ordered = Items::where('category_id', $request->category_id)->max('ordered') + 1;
//        if($request->category_id < 3){
//            $obj->details_ar = $request->details_ar;
//            $obj->details_tr = $request->details_tr;
//        }elseif($request->category_id > 3){
//            $obj->details_ar = str_replace('"',"'",$request->details_ar1);
//            $obj->details_tr = str_replace('"',"'",$request->details_tr1);
//        }

        $obj->price = $request->price;

        if($request->highest_quantity){
        $obj->highest_quantity = $request->highest_quantity;
      }

        if ($request->quantity) {
            $obj->quantity = $request->quantity;
        } else {
            $obj->quantity = 10000;
        }


        if (isset($request->special)) {
            $obj->special = 1;
        } else {
            $obj->special = 0;
        }

        if (isset($request->offer)) {
            $obj->offer = 1;
        } else {
            $obj->offer = 0;
        }

        $obj->lang = $request->lang;

        if ($request->discount_price) {
            $obj->discount_price = $request->discount_price;
        } else {
            $obj->discount_price = 0;
        }


        $new_image = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $new_image = time() . "." . $request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath . '/' . $new_image);
            $img = Image::make($destinationPath . '/' . $new_image);
            $img->fit(intval($width / 2), intval($height / 2));

            // save image
            $new_img = $img->save($destinationPath . '/' . $new_image);

            //$path = $image->move($destinationPath, $new_image);
            $obj->image = $new_image;
        }


        if (isset($request->active)) {
            $obj->active = 1;
        } else {
            $obj->active = 0;
        }


        $obj->user_id = Auth::id();
        $obj->sub_category_id = $request->sub_category_id;
        $obj->save();

        $max = DB::table('market')
            ->where('category_id', $obj->category_id)
            ->where('sub_category_id', $obj->sub_category_id)->max('ordered');

        $arr = [];
        $max++;

        $arr[] = [
            'item_id' => $obj->id,
            'category_id' => $obj->category_id,
            'sub_category_id' => $obj->sub_category_id,
            'ordered' => $max

        ];


        if (isset($request->viewer)) {

            foreach ($request->viewer as $v) {
                //'sub_category_id' => $request->sub_viewer[$key] > 0 ? $request->sub_viewer[$key] : 0
                //if($v)
                $max++;
                $s = 'sub_viewer_' . $v;
                $arr[] = [
                    'item_id' => $obj->id,
                    'category_id' => $v,
                    'sub_category_id' => $request->$s,
                    'ordered' => $max

                ];
            }

        }

        $res = Market::insert($arr);


        return $obj;
    }

    public function update($request, $id)
    {

        // TODO: Implement update() method.
        $obj = Items::find($id);
        $obj->name_ar = $request->name_ar ? $request->name_ar : '';
        $obj->name_tr = $request->name_tr ? $request->name_tr : '';
        $obj->category_id = $request->category_id;

        $obj->brands_id = $request->brands_id;

        $obj->unit_id = 1;
        $obj->feature_id = $request->feature_id;
        $obj->unit_name_ar = $request->unit_name_ar;
        $obj->unit_name_tr = $request->unit_name_tr;
        $obj->details_ar = $request->details_ar;
        $obj->details_tr = $request->details_tr;
        if ($request->limitStoreBuy) {
            $obj->limit_store_buy = $request->limitStoreBuy;
        }
        $obj->barcode = $request->barcode;
        $obj->keyword = $request->keyword;

        $obj->price = $request->price;

      if($request->highest_quantity){
        $obj->highest_quantity = $request->highest_quantity;
      }

      if ($request->quantity) {
            $obj->quantity = $request->quantity;
        } else {
            $obj->quantity = 10000;
        }

        if (isset($request->special)) {
            $obj->special = 1;
        } else {
            $obj->special = 0;
        }

        if (isset($request->offer)) {
            $obj->offer = 1;
        } else {
            $obj->offer = 0;
        }

        $obj->lang = $request->lang;

        if ($request->discount_price) {
            $obj->discount_price = $request->discount_price;
        } else {
            $obj->discount_price = 0;
        }

        if ($request->hasFile('image') and $request->file('image') != $request->old_image) {
            $image = $request->file('image');
            $new_image = time() . "." . $request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
            list($width, $height) = getimagesize($destinationPath . '/' . $new_image);
            $img = Image::make($destinationPath . '/' . $new_image);
            $img->fit(intval($width / 2), intval($height / 2));

            // save image
            $new_img = $img->save($destinationPath . '/' . $new_image);
            $old_image = explode('/', $request->old_image);
            try {
                unlink(public_path('/files') . '/' . end($old_image));
            } catch (\Exception $e) {

            }
            $obj->image = $new_image;
        }


//        if (isset($request->active)) {
//            $obj->active = 1;
//        } else {
//            $obj->active = 0;
//        }


        if ($request->category_id != 1 && $request->category_id != 2) {
            $postion =   DB::table('market')->where('item_id',$obj->id) ->where('category_id', $request->category_id)
                ->where('sub_category_id', $request->sub_category_id)->first();
            DB::table('market')->where('item_id',$obj->id)->delete();

             if ($request->sub_category_id){

                 $max = DB::table('market')
                     ->where('category_id', $request->category_id)
                     ->where('sub_category_id', $request->sub_category_id)->max('ordered');

                 $max++;
                 if ($postion)
                     $max = $postion->ordered;
                 Market::create([
                     'item_id' => $obj->id,
                     'category_id' => $request->category_id,
                     'sub_category_id' => $request->sub_category_id,
                     'ordered' => $max,

                 ]);
             }else{
                 $postion =   DB::table('market')->where('item_id',$obj->id) ->where('category_id', $request->category_id)
                    ->first();

                 $max = DB::table('market')
                     ->where('category_id', $request->category_id)
                    ->max('ordered');
                 $max++;
                 if ($postion)
                     $max = $postion->ordered;
                 Market::create([
                     'item_id' => $obj->id,
                     'category_id' => $request->category_id,
                     'ordered' => $max,

                 ]);
             }


            if(isset($request->viewer)){

                foreach ($request->viewer as $v){
                    $s = 'sub_viewer_'.$v;
                    if ($request->$s){
                        $postion =   DB::table('market')
                            ->where('item_id',$obj->id) ->where('category_id', $request->category_id)->where('sub_category_id', $request->$s)
                            ->first();
                        $max = DB::table('market')
                            ->where('category_id', $v)
                            ->where('sub_category_id', $request->$s)->max('ordered');
                        $max++;
                        if ($postion)
                            $max = $postion->ordered;
                        Market::create([
                            'item_id' => $obj->id,
                            'category_id' => $v,
                            'sub_category_id' => $request->$s,
                            'ordered' => $max,

                        ]);
                    }else{
                        $postion =   DB::table('market')
                            ->where('item_id',$obj->id) ->where('category_id', $request->category_id)
                            ->first();
                        $max = DB::table('market')
                            ->where('category_id', $v)->max('ordered');
                        $max++;

                        if ($postion)
                            $max = $postion->ordered;
                        Market::create([
                            'item_id' => $obj->id,
                            'category_id' => $v,
                            'ordered' => $max,

                        ]);
                    }



                }


            }

        }
//        else{
//            DB::table('market')->where('item_id',$obj->id)->delete();
//
//            $max = DB::table('market')
//                ->where('category_id', $obj->category_id)
//                ->where('sub_category_id', $obj->sub_category_id)->max('ordered');
//
//            $max++;
//
//
//            $arr1[] = [
//                'item_id' => $obj->id,
//                'category_id' => $obj->category_id,
//                'sub_category_id' => $obj->sub_category_id,
//                'ordered' => $max
//
//            ];
//
//            Market::insert($arr1);
//        }

        $obj->sub_category_id = $request->sub_category_id;
        $obj->save();
        return $obj;
    }


    public function delete($id)
    {
        // TODO: Implement delete() method.
        $old = Items::where('id', $id)->first();
        try {
            unlink(public_path('/files') . '/' . $old->image);
        } catch (\Exception $e) {

        }

        Items::where('id', '=', $id)->delete();

    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.

        Items::whereIn('id', $id)->delete();
    }

    public function show($id)
    {
        return Items::where('id', '=', $id)->get();
    }


    public function activation($id, $type)
    {
        // TODO: Implement update() method.
        if ($type == 1) {
            $obj = Items::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        } else {
            $obj = Items::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }

}
