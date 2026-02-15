<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Input;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Zizaco\Entrust\Traits\EntrustUserTrait;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'locations', 'role_id', 'current_country', 'countries', 'locations', 'langs','fcm_token'
    ];
    const MANAGER = 4;
    const COUNTRY_MANAGER = 5;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];
    protected $casts = [
        'locations' => 'array',
    ];

    public static $columns = [
        [
            'text' => 'name',
            'value' => 'name',
        ],
        [
            'text' => 'email',
            'value' => 'email',
        ],


        [
            'text' => 'actions',
            'value' => 'actions',
        ]
    ];


    public static $actions = [
        [
            'key' => 'edit',
            'route' => 'admin.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'icon' => 'mdi-delete'
        ],
    ];


    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';


        if ($searchKey) {
            $q->Where('name', 'like', '%' . $searchKey . '%')->
            orWhere('email', 'like', '%' . $searchKey . '%');

        }


        return $q;

    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * return role name from roles belongs to many relation
     *
     * @return string
     */
    public function getRoleNameAttribute()
    {
//        $role = $this->roles()->first();
//        return isset($role) ? $role->display_name : '';
        return $this->role->display_name;
    }

    /**
     * return role name from roles belongs to many relation
     *
     * @return string
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id')->withDefault(['display_name' => '']);
    }

    /**
     * get permissions based on current role for user
     * if role is exist returned value will be array of permissions' name
     * else will be empty array
     *
     * @return array
     * @author WeSSaM
     */
    public function permissions()
    {
        return isset($this->role) ? $this->role->perms()->pluck('name')->toArray() : [];
    }

    /**
     * @return array
     * @author WeSSaM
     */
    public function sanitizePermissions()
    {
        $result = [];
        foreach (config('roles') as $parentRole => $role) {
            if (is_array($role))
                foreach ($role as $key => $permission) {
                    if (in_array($permission, $this->permissions()))
                        array_push($result, "$parentRole.$key");
                }

            else if (in_array($role, $this->permissions()))
                array_push($result, "$parentRole");


        }
        return $result;
    }
    public function country(){
        return $this->belongsTo(Country::class , 'current_country','id');
    }

}
