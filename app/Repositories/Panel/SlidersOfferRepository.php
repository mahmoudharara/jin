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

use App\SlidersOffer;
use App\Repositories\ModelRepository;
use App\Resturant;
use App\ResturantHashes;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SlidersOfferRepository extends ModelRepository implements ModelInterface
{

    protected $model = SlidersOffer::class;
   

    

    /**
     * @param Orders $branche
     * @param Request $request
     * @return Orders
     */

}
