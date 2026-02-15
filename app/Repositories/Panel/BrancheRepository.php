<?php
/**
 * Created by PhpStorm.
 * User: Emad
 * Date: 28/05/2020
 * Time: 11:45 PM
 */

namespace App\Repositories\Panel;


use App\Branche;
use App\BrancheTable;
use App\Country;

use App\Interfaces\ModelInterface;
use App\ItemAddition;
use App\Models\DiscountCode;

use App\Repositories\ModelRepository;
use App\Resturant;
use App\ResturantHashes;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BrancheRepository extends ModelRepository implements ModelInterface
{

    protected $model = Branche::class;


    /**
     * @param Branche $branche
     * @param Request $request
     * @return Branche
     */
    public function sync(Branche $branche, Request $request) {


//        $branche->tables()->delete();

        $last_hashe = ResturantHashes::orderBy('id', 'DESC')->first();
//        dd($last_hashe);
        if ($last_hashe && $this->nextCode($last_hashe->code)){
            $last_hashe =     $this->nextCode($last_hashe->code);
        }else{
            $last_hashe = '0000';
        }

        BrancheTable::where('branch_id',$branche->id)->whereNotIn('id',$request->ids??[])->delete();
        $tables =$request->ids;
        $old = ResturantHashes::where('restaurant_id',$branche->resturant_id)->where('branch_id',$branche->id)->first();
        if(!$old){

            ResturantHashes::create([
                'token' => bin2hex(openssl_random_pseudo_bytes(15)),
                'code' => $last_hashe,
                'restaurant_id' => $branche->resturant_id,
                'branch_id' => $branche->id,
            ]);
        }

        if ($request->tables){
            ResturantHashes::where('restaurant_id',$branche->resturant_id)
                ->where('branch_id',$branche->id)
                ->whereNotIn('table_id',$tables)
                ->delete();

            $hashes = ResturantHashes::where('restaurant_id',$branche->resturant_id)
                ->where('branch_id',$branche->id)
                ->whereIn('table_id',$tables)
                ->pluck('table_id')->toArray();
            foreach ($request->tables as $key=>$table) {
//
                $obj = BrancheTable::
                updateOrCreate(
                    ['id' =>$request->ids[$key]],
                    ['name'=> $table, 'branch_id'=>$branche->id]
                );

                if(!in_array($request->ids[$key],$hashes) && $this->nextCode($last_hashe)){
                   $resturantHashes =  ResturantHashes::create([
                        'token' => bin2hex(openssl_random_pseudo_bytes(15)),
                        'code' => $this->nextCode($last_hashe),
                        'restaurant_id' => $branche->resturant_id,
                        'branch_id' => $branche->id,
                        'table_id' => $obj->id,
                    ]);
                    $last_hashe = $resturantHashes->code;
                }

            }



        }



        return $branche;
    }

    public function query()
    {

        if (Auth::guard('restaurant')->check())
         return $this->model::query()->where('resturant_id' ,Auth::guard('restaurant')->user()->id )->with('tables');
    }


    public function nextCode($code){
        if (strlen($code) != 4) return 0;
        if ($code == "zzzz") return 0;

        $position = 3;
        for($i=$position; $i>0; --$i) {
            $first_digit = $code[$i];
            if ($first_digit == 9){ // last char in number
                $next_digit = 'a';
                $code[$i] = $next_digit;
                break;
            }elseif($first_digit == 'z'){ // last char in char
                if ($code[$i-1] != 'z'){ // if prev char not z
                    $privious_digit = $code[$i-1];

                    if ($privious_digit == 9){
                        $next_digit = 'a';
                    }   else{
                        $next_digit = ++$privious_digit ;
                    }
                    $p_i = $i - 1;
                    $code[$p_i] = $next_digit;
                    $code[$i] = 0;
                    break;
                }else{
                    $code[$i] = 0;
                    continue;
                }

            }else{
                if ($first_digit == 9){
                    $next_digit = 'a';
                }else{
                    $next_digit = ++$first_digit  ;
                }


                if (strlen($next_digit) > 1) {
                    $next_digit = $next_digit[0];
                }

                $code[$i] = $next_digit;
                break;
            }
//


        }
   return $code;



    }

}