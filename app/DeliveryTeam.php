<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Tymon\JWTAuth\Contracts\JWTSubject;

class DeliveryTeam extends Authenticatable implements JWTSubject
{

    use SoftDeletes;
    //
    protected $table = "delivery_team";
    protected $fillable = ['id','mobile','type','full_name','status','access_token','device_token','lang','vehicle_type','vehicle_number',
'location_id','country_id','password','created_at','updated_at',];
    protected $with = ['location'];

    public function location()
    {
        return $this->belongsTo('App\Locations','location_id');
    }
    public function country()
    {
        return $this->belongsTo(Country::class,'country_id');
    }



    public static $columns = [
        [
            'text' => 'name',
            'value' => 'full_name',
        ],
        [
            'text' => 'mobile',
            'value' => 'mobile'
        ],
        [
            'text' => 'actions',
            'value' => 'actions',
        ]
    ];

    /**
     * list's actions
     * @const
     * @author WeSSaM
     */

    public static $actions = [
        [
            'key' => 'edit',
            'route' => 'delivery.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'icon' => 'mdi-delete'
        ],
    ];
    public static $actionsGroup = [
        [
            'key' => 'delete',
            'icon' => 'fas fa-trash-alt',
            'color' => 'danger'
        ]
    ];
public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';
        $location_id = $query['location_id'] ?? '';
        if ($searchKey) {
            $q->Where('full_name', 'like', '%' . $searchKey . '%')
           ->orWhere('mobile', 'like', '%' . $searchKey . '%');
        }


        if ($location_id) {
            $q->whereHas('location', function ($query) use ($location_id) {
                $query->where('location_id', $location_id);
            });

        }


        return $q;

    }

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
