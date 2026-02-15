<?php namespace App;

use Zizaco\Entrust\EntrustPermission;

class Permission extends BaseModel
{
    protected $table = "permissions";
    protected $fillable = [
        'name','display_name','description'
    ];


}
