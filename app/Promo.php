<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class Promo extends BaseModel
{
    protected $table = "promo_code";
    protected $fillable = ['id','codetext','type','discount','date_from','date_to',
    'active','country_id','created_at','updated_at','once',
];
    public static $columns = [
    [
        'text' => 'name',
        'value' => 'codetext',
    ],
    [
        'text' => 'discount',
        'value' => 'discount',
    ],
    [
        'text' => 'date_from',
        'value' => 'date_from',
    ],
    [
        'text' => 'date_to',
        'value' => 'date_to',
    ],


    [
        'text' => 'actions',
        'value' => 'actions',
    ]
];


    public static $actions = [
        [
            'key' => 'edit',
            'route' => 'promo.edit',
            'icon' => 'mdi-pencil',
            'color' => 'success'
        ],
        [
            'key' => 'delete',
            'icon' => 'mdi-delete',
            'color' => 'danger'
        ],
    ];

    public function scopeSearch($q, Request $request)
{
    $query = $request->get('query');
    $searchKey = $query['generalSearch'] ?? '';
    $Category_active = $query['Category_active'] ?? '';

    if ($searchKey) {
        $q->Where('codetext', 'like', '%' . $searchKey . '%')
       ;
    }


    if ($Category_active!= null) {

        $q->where('active' ,$Category_active );


    }
    return $q;

}
    //
}
