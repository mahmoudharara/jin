<?php

namespace App;


class CategoryOrdered extends BaseModel
{
    protected $table = 'category_ordered';
    protected $fillable = [
        'id',
        'category_id',
        'location_id',
        'ordered',
        'created_at',
        'updated_at'
    ];

    public function category_data()
    {
        return $this->hasMany('App\Category', 'id', 'category_id');
    }
}
