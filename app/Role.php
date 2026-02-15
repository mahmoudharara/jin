<?php namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
//use Zizaco\Entrust\EntrustRole;

class Role extends BaseModel

{

    protected $table = "roles";
    protected $fillable = [
        'id', 'name', 'display_name', 'description', 'country_id', 'created_at', 'updated_at'
    ];

//    public function findOrCreate(Request $request){
//        $role = $this->where('name',$request->name)->first();
//        return (isset($role) && $role->update(['description'=>$request->description]))? $role : $this->create(['name'=>$request->name,'display_name'=>$request->display_name,'description'=>$request->description]);
//    }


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
            'text' => 'role.name',
            'value' => 'name',
        ],
        [
            'text' => 'role.description',
            'value' => 'description',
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
            'color' => 'success',
            'route' => 'role.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'color' => 'danger',
            'icon' => 'mdi-delete',
        ],
    ];
    public function perms()
    {
        return $this->belongsToMany(Permission::class);
    }


    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';


        if ($searchKey) {

            $q->where('name', 'like', '%' . $searchKey . '%');

        }

        return $q;

    }

}
