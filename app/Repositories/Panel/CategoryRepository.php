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

use App\Category;
use App\Repositories\ModelRepository;
use App\Resturant;
use App\ResturantHashes;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryRepository extends ModelRepository implements ModelInterface
{

    protected $model = Category::class;
    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = Category::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = Category::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }



}
