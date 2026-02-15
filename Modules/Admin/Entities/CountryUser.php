<?php

namespace Modules\Admin\Entities;

class CountryUser extends BasicUser
{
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
    public static $actions = [
        [
            'key' => 'edit',
            'route' => 'admin.user.edit',
            'icon' => 'mdi-pencil'
        ],
        [
            'key' => 'delete',
            'icon' => 'mdi-delete'
        ],
    ];




}
