<?php
/**
 * Created by PhpStorm.
 * User: Emad
 * Date: 28/05/2020
 * Time: 11:45 PM
 */

namespace App\Repositories\Panel;




use App\Interfaces\ModelInterface;
use App\ItemAddition;
use App\Locations;
use App\Models\DiscountCode;


use App\Repositories\ModelRepository;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationRepository extends ModelRepository implements ModelInterface
{

    protected $model = Locations::class;


    /**
     * @param Locations $locations
     * @param Request $request
     * @return Locations
     */


}
