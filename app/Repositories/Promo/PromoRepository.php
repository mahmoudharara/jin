<?php
namespace App\Repositories\Promo;

use App\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PromoRepository implements IPromoRepository {

    public function index()
    {
        // TODO: Implement index() method.
        $data = DB::table('promo_code')->select('promo_code.*')
            ->where('country_id',auth()->user()->current_country)
            ->selectRaw("(select count(id) from orders where id_promo = promo_code.id) as used_count")->OrderBy('id','desc')->get();
        return $data; //Promo::selectRaw("(select count(id) from orders where id_promo = promo_code.id) as total_quantity")->OrderBy('id','desc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new Promo();
        $obj->codetext = $request->codetext;
        $obj->discount = $request->discount;
        $obj->type = $request->type;
        $obj->once = $request->once;
        $obj->date_from = $request->date_from;
        $obj->date_to = $request->date_to;

        //where('country_id',auth()->user()->current_country)
        $obj->country_id = auth()->user()->current_country;

        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }

        $obj->save();
        return $obj;
    }

    public function update($request,$id)
    {
        // TODO: Implement update() method.
        $obj = Promo::find($id);
        $obj->codetext = $request->codetext;
        $obj->type = $request->type;
        $obj->once = $request->once;
        $obj->discount = $request->discount;
        $obj->date_from = $request->date_from;
        $obj->date_to = $request->date_to;
        if(isset($request->active)){
            $obj->active = 1;
        }else{
            $obj->active = 0;
        }
        $obj->save();
        return $obj;
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.

        Promo::where('id','=',$id)->delete();
    }

    public function show($id)
    {
        return Promo::where('id','=',$id)->get();
    }

    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Promo::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Promo::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }
}
