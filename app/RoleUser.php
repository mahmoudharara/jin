<?php namespace App;

use Illuminate\Database\Eloquent\Model;

class RoleUser extends BaseModel
{
    protected $table = "role_user";
    protected $fillable = ['user_id','role_id'
];
    public $timestamps = false;


}
