<?php

namespace Modules\Admin\Entities;

class CountryAdminUser extends BasicUser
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




}
