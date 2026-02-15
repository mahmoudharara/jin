<?php

namespace Modules\Admin\Entities;

use App\Orders;
use App\User;

class BasicUser extends User
{

    protected $table = "users";


    protected $appends = [];

    protected $casts = [
        'countries' => 'array',
        'locations' => 'array'
    ];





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

    /**
     * list's actions
     * @const
     * @author WeSSaM
     */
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


    /**
     * list's actions group
     * @const
     * @author WeSSaM
     */
    public static $actionsGroup = [
        [
            'key' => 'delete',
            'icon' => 'fas fa-trash-alt',
            'color' => 'danger'
        ],

    ];



}
