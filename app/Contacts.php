<?php

namespace App;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class Contacts extends BaseModel
{
    protected $table = "contacts";
    use SoftDeletes;

    protected $fillable = ['id'
        , 'title'
        , 'body'
        , 'image'
        , 'customer_id'
        , 'customer_data'
        , 'type', 'created_at', 'updated_at',

    ];
    protected $with = ['customer_data',];

    public function customer_data()
    {
        return $this->belongsTo('App\Customer', 'customer_id', 'id')->withDefault(['full_name' => '']);
    }

    public function customer()
    {
        return $this->belongsTo('App\Customer', 'customer_id', 'id')
            ->withDefault(['full_name' => '', 'mobile' => '']);
    }

    public function scopeSearch($q, Request $request)
    {
        $query = $request->get('query');
        $searchKey = $query['generalSearch'] ?? '';
        $Category_active = $query['Category_active'] ?? '';


        if ($searchKey) {
            $q->whereHas('customer_data', function ($query) use ($searchKey) {
                $query->whereRaw("concat(first_name, ' ', last_name) like '%$searchKey%'")
                    ->orWhere('mobile', 'like', '%' . $searchKey . '%');
            });
        }


        return $q;

    }
}
