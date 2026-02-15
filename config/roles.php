<?php

/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 11/1/2021
 * Time: 11:44 م
 */
return [


    'sort' => 'sort',
    'category' => [
        'all' => 'department_of_departments',
        'create' => 'department_of_departments',
        'edit' => 'department_of_departments',
    ],
    'sub-category' => [
        'all' => 'sub_departments_management',
        'create' => 'sub_departments_management',
        'edit' => 'sub_departments_management',
    ],
    'item' => [
        'all' => 'items_show',
        'create' => 'items_show',
        'edit' => 'items_show',
        'show' => 'items_show',
        'excel_item_create'=>'items_show'
    ],

    'feature' => [
        'all' => 'features',
        'edit' => 'features',
        'create' => 'features',
//        'create' => 'feature_management',
    ],
    'brand' => [
        'all' => 'bradn',
        'edit' => 'bradn',
        'create' => 'bradn',
//        'create' => 'brands_management',
    ],
    'store' => [
        'all' => 'stores_show',
        'items' => 'stores_show',
        'transaction' => 'stores_add_transaction',
        'uplodRandomAmount' => 'uplodRandomAmount',
        'uploadItemPrice' => 'uplodRandomAmount',

    ],
    'order' => [
        'previous' => 'archives_orders_show',
        'today' => 'orders_daily_show',
        'tomorrow' => 'orders_daily_show',
    ],
    'report' => [
        'show' => 'orders_and_distribution',
    ],

    'customer' => [
        'all' => 'custumer_show',
        'edit' => 'custumer_show',
        'show' => 'custumer_show',
    ],
    'delivery' => [
        'all' => 'delivery_management',
        'edit' => 'delivery_management',
        'create' => 'delivery_management',
    ],

    'offer-slider' => [
        'all' => 'slider_management_offers',
        'create' => 'slider_management_offers',
        'edit' => 'slider_management_offers',
    ],

    'promo' => [
        'all' => 'promo_code_management',
        'edit' => 'promo_code_management',
        'create' => 'promo_code_management',
        'show' => 'promo_code_management',
    ],

    'place' => [
        'all' => 'district_management',
        'create' => 'district_management',
        'edit' => 'district_management',
    ],

    'role' => [
        'all' => 'role_show',
        'create' => 'role_show',
        'edit' => 'role_show',
    ],


    'country' => [
        'all' => 'main_admin',
        'edit' => 'main_admin',
        'create' => 'main_admin',
    ],
    'piece' => [
        'all' => 'pieces',
        'edit' => 'pieces',
        'create' => 'pieces',
    ],

    'admin' => [
        'country' => 'main_admin',
        'user' => 'countries_user',
        'user.edit' => 'countries_user',
        'createUser' => 'countries_user',
        'create' => 'main_admin',
        'edit' => 'main_admin',

//        'show' => 'countries_admins',
    ],
    'products_group' => [
        'all' => 'groups',
        'edit' => 'groups',
        'create' => 'groups',
    ],


    'app' => [
        'all' => 'main_admin',
        'edit' => 'main_admin',
        'show' => 'main_admin',
    ],
    'slider' => [
        'all' => 'slider_image_management',
        'edit' => 'slider_image_management',
        'create' => 'slider_image_management',
    ],
    'notification' => [
        'all' => 'customer_send_notification',
        'send' => 'customer_send_notification',
    ],

    // first 3
    'dashboard' => 'main',
    'policy' => 'main_admin',
    'social' => 'social',
    'chat' => 'chat',








];
