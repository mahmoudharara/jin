<?php

namespace App;

use App\Traits\SetTimeZone;
use Carbon\Carbon;
use Firebase\FCM\Traits\Firebase;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Customer extends Authenticatable implements JWTSubject
{
    use SoftDeletes , SetTimeZone,Firebase;
    protected $table = "customer";
    protected $fillable = ['id'
        , 'mobile'
        , 'first_name'
        , 'last_name'
        , 'verify_code'
        , 'editable_code'
        , 'new_mobile'
        , 'status'
        , 'type'
        , 'country_id'
        , 'version_name'
        , 'access_token'
        , 'device_token'
        , 'active'
        , 'lang'
        , 'model'
        , 'version'
        , 'is_show'
        , 'notes'
        , 'locations'
        , 'email'
    ];
    protected $searchable = ['mobile', 'first_name', 'first_name'];
    protected $casts = ['locations' => 'Array'];

    /**
     * front-end table's columns
     *
     * this columns will be shown in the
     * front-end's table
     * @author WeSSaM
     * @var array
     *
     */
    public static $columns = [
        [
            'text' => 'customer_name',
            'value' => 'name',
        ],
        [
            'text' => 'mobile',
            'value' => 'mobile'
        ],
        [
            'text' => 'type',
            'value' => 'device_type'
        ],
        [
            'text' => 'version_name',
            'value' => 'version_name'
        ],
//        [
//            'text' => 'region',
//            'value' => 'region'
//        ],
        [
            'text' => 'activate',
            'value' => 'status'
        ],
        [
            'text' => 'device_model',
            'value' => 'model'
        ],
        [
            'text' => 'device_version',
            'value' => 'version'
        ],
        [
            'text' => 'registration_date',
            'value' => 'diff_created_at'
        ],
        [
            'text' => 'actions',
            'value' => 'actions',
            'width' => '10%'
        ]
    ];

    /**
     * list's actions
     * @const
     * @author WeSSaM
     */
    public static $actions = [
        [
            'key' => 'view',
            'color' => 'warning',
            'route' => 'customer.show',
            'icon' => 'fas fa-eye'
        ],
        [
            'key' => 'edit',
            'color' => 'success',
            'route' => 'customer.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'icon' => 'mdi-delete',
        ],
    ];


    /**
     * list's actions group
     * @const
     * @author WeSSaM
     */
    public static $actionsGroup = [
        [
            'key' => 'delete',
            'icon' => 'fas fa-trash-alt',
            'color' => 'danger'
        ],
        [
            'key' => 'send',
            'icon' => 'fas fa-paper-plane',
            'color' => 'success'
        ]
    ];

    /**
     * front-end filters
     *
     * @author WeSSaM
     * @var array
     */
    public static $filters = [

    ];


    protected $appends = ['region', 'country_code'];

    /**
     * @return string
     * @author WeSSaM
     */
    public function getFullNameAttribute()
    {
        return "$this->first_name $this->last_name";
    }

    public function getCountryCodeAttribute()
    {
        return $this->belongsTo(Country::class, 'country_id')->first()->intro_state;
    }
    public function customerSMS()
    {
        return $this->hasMany(CustomerSMS::class, 'customer_id')->whereDate('created_at', Carbon::today()) ;
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');

    }

    public function getActiveAttribute()
    {
        return (string)$this->attributes['active'];

    }

    public function getCountryIdAttribute()
    {
        return (string)$this->attributes['country_id'];

    }

    public function getLangAttribute()
    {
        return (string)$this->attributes['lang'];

    }

    public function getIsShowAttribute()
    {
        return (string)$this->attributes['is_show'];

    }

    public function getRegionAttribute()
    {
        $dataCustomerLocationHome = CustomerAddresses::where('customer_id', $this->id)->where('name', 'البيت')->first();
        $dataCustomerLocationWork = CustomerAddresses::where('customer_id', $this->id)->where('name', 'العمل')->first();
        if (isset($dataCustomerLocationHome->location_id) && $dataCustomerLocationHome->location_id != 0) {
            return (string)$dataCustomerLocationHome->location_id;

        } elseif (isset($dataCustomerLocationWork->location_id) && $dataCustomerLocationWork->location_id != 0) {
            return (string)$dataCustomerLocationWork->location_id;
        }
//            if ($this->GetArea($dataCustomerLocationHome->latitude, $dataCustomerLocationHome->longitude) != 0) {
//                return $this->GetArea($dataCustomerLocationHome->latitude, $dataCustomerLocationHome->longitude);
//            } else {
//                if ($dataCustomerLocationWork) {
//                    return $this->GetArea($dataCustomerLocationWork->latitude, $dataCustomerLocationWork->longitude);
//
//                } else {
//                    return 0;
//                }
//
//            }

        else {
            return (string)0;
        }


    }

    public function GetArea($lat, $lng)
    {
        $locations = Locations::where('active', 1)->pluck('id');
        $a = LocationData::whereIn('location_id', $locations)->get();
        $as = $a->pluck('location_id')->toArray();
        $collection = collect($as);
        $unique = $collection->unique();
        $unique->values()->all();
        $types = $unique->values()->all();
        //64.698983, 15.930053 | 41.13113153901535, 28.781276531517506
        //41.112149762176585, 28.78106484564853
        $longitude_x = $lat; //43.735615495804396; //64.698983;  // x-coordinate of the point to test
        $latitude_y = $lng;//28.68001844734; //15.930053;
        $res = 0;
        foreach ($types as $t) {
            $vertices_x = $a->where('location_id', $t)->pluck('lat')->toArray(); // x-coordinates of the vertices of the polygon
            $vertices_y = $a->where('location_id', $t)->pluck('lng')->toArray(); // y-coordinates of the vertices of the polygon
            $points_polygon = count($vertices_x) - 1;  // number vertices - zero-based array
            // y-coordinate of the point to test
            if ($this->is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)) {
                $res = $t;
                break;
            }
        }

        return $res;

    }

    function is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)
    {
        $i = $j = $c = 0;
        for ($i = 0, $j = $points_polygon; $i < $points_polygon; $j = $i++) {
            if ((($vertices_y[$i] >= $latitude_y != ($vertices_y[$j] >= $latitude_y)) &&
                ($longitude_x <= ($vertices_x[$j] - $vertices_x[$i]) * ($latitude_y - $vertices_y[$i]) / ($vertices_y[$j] - $vertices_y[$i]) + $vertices_x[$i])))
                $c = !$c;
        }
        return $c;
    }

    public function address_data()
    {
        return $this->hasMany('App\CustomerAddresses', 'customer_id', 'id');
    }

    public function customerFavorite()
    {
        return $this->hasMany(CustomerFavorite::class, 'customer_id' ,'id')->has('item');
    }


    public function orders()
    {
        return $this->hasMany(Orders::class, 'customer_id');
    }

    public function scopeSearch($q, Request $request)
    {
        if ($request->location_ids)
          $q->where(function ($innerQuery) use($request) {
                foreach ($request->location_ids as $location) {
                     $innerQuery = $innerQuery->orWhereJsonContains('locations', $location);
                }

            });

        if ($request->date_from)
            $q->whereDate('created_at', '>' ,$request->date_from ) ;

        if ($request->date_to)
            $q->whereDate('created_at' , '<' ,$request->date_to ) ;

//dd($q->toSql());
        return $q;
    }

    //

    /**
     * @inheritDoc
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * @inheritDoc
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
