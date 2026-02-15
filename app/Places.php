<?php

namespace App;

use Illuminate\Support\Facades\App;

class Places extends BaseModel
{
    //
    protected $table = 'places';
    protected $fillable = [
        'name_ar',
        'name_tr',
        'name_en',
    ];

    protected $appends = ['name'];

    /**
     * get name according to current language
     *
     * @return mixed
     * @author WeSSaM
     */
    public function getNameAttribute()
    {
        $attribute = "name_" . App::getLocale();
        return $this->$attribute;
    }
}
