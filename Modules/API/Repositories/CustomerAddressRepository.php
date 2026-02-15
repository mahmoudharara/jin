<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\Customer;
use App\CustomerAddresses;
use App\CustomerPlaces;
use App\LocationData;
use App\Locations;

use App\LocationsWorkTime;
use App\TimeWorkingDaily;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Modules\API\Http\Resources\CustomerAddressResource;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Http\Resources\LocationResource;
use Modules\API\Http\Resources\WorkingTimeResource;
use Modules\Core\Repositories\Api\BaseRepository;

class CustomerAddressRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = CustomerAddresses::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = CustomerAddressResource::class;


    public function getQuery()
    {
        $q = parent::getQuery();

        $q = $q->where('customer_id', auth_customer()->id);

        return $q;
    }

    /**
     * @param Request $request
     * @param null $model
     * @return array
     */
    protected function getAttributes(Request $request , $model =null)
    {
        $data = $this->__serializeAttributes($request->all());
        $data['location_id'] = $this->getArea($request->latitude, $request->longitude);
        $data['customer_id'] = auth_customer()->id;
        if (request()->isMethod('post'))
            $data['icon'] = 'other.png';

        return array_merge($data, $this->parseTranslatedAttributes($request));
    }

    /**
     * @param $model
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function saving($model, Request $request)
    {


        CustomerPlaces::where('address_id', $model->id)->delete();
        foreach (json_decode($request->places) as $place) {
            if ($place) {
                $insert[] = [
                    'customer_id' => auth_customer()->id,
                    'address_id' => $model->id,
                    'place_id' => $place->place_id,
                    'details' => $place->details,
                ];
            }

        }
        if (isset($insert)) {
            CustomerPlaces::insert($insert);
        }
        return $model;
    }

    public function getArea($lat, $lng)
    {

        $locations = Locations::where('active', 1)->pluck('id');
        $a = LocationData::whereIn('location_id', $locations)->get();

        $as = $a->pluck('location_id')->toArray();
        $collection = collect($as);
        $unique = $collection->unique();
        $unique->values()->all();
        $types = $unique->values()->all();

        $longitude_x = $lat; //43.735615495804396; //64.698983;  // x-coordinate of the point to test
        $latitude_y = $lng;//28.68001844734; //15.930053;
        $res = 5540;
        foreach ($types as $t) {
            $vertices_x = $a->where('location_id', $t)->pluck('lat')->toArray(); // x-coordinates of the vertices of the polygon
            $vertices_y = $a->where('location_id', $t)->pluck('lng')->toArray(); // y-coordinates of the vertices of the polygon
            $points_polygon = count($vertices_x) - 1;  // number vertices - zero-based array
            // y-coordinate of the point to test
            if (is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)) {
                $res = $t;
                break;
            }
        }

        return $res;

    }

}
