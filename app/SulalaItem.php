<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SulalaItem extends BaseModel
{
    protected $fillable = ['barcode','unit','fam_code','quantity','price','name'];
}
