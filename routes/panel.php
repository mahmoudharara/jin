<?php

use Illuminate\Support\Facades\Route;

Route::get('orders/test-new', ['uses' => 'OrderController@testNewOrders']);
Route::get('home', ['as' => 'reports', 'uses' => 'IndexController@index']);
//$this->get('login', 'Auth\LoginController@showLoginForm')->name('login');
//$this->post('login', 'Auth\LoginController@login');
//$this->post('logout', 'Auth\LoginController@logout')->name('logout');

Route::get('lang/{lang}', ['as' => 'lang.switch', 'uses' => 'web\LangController@switchLang']);

Route::group(['prefix' => 'notifications', 'as' => 'notifications.'], function () {
    Route::get('/all', ['as' => 'index', 'uses' => 'NotificationController@index']);
    Route::get('/', ['as' => 'fitch', 'uses' => 'NotificationController@fitch']);
});


Route::group(['middleware' => 'auth'], function () {
    Route::resource('group', 'GroupController');
    Route::get('/group/all/data', ['as' => 'group.all.data', 'uses' => 'GroupController@getDataTable']);
    Route::post('/group/{id}/product', ['as' => 'group.product', 'uses' => 'GroupController@addToGroup']);

    Route::resource('piece', 'PieceController');
    Route::get('/piece/all/data', ['as' => 'piece.all.data', 'uses' => 'PieceController@getDataTable']);

    Route::group(['prefix' => 'contacts', 'as' => 'contacts.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'SmsController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'SmsController@getDataTable']);
        });
    });
    Route::group(['prefix' => 'slidersoffer', 'as' => 'slidersoffer.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'SlidersOfferController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'SlidersOfferController@getDataTable']);
        });
    });
    Route::group(['prefix' => 'items', 'as' => 'items.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'ItemController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'ItemController@getDataTable']);
        });
    });


    Route::group(['prefix' => 'promo', 'as' => 'promo.'], function () {
        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'PromoController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'PromoController@getDataTable']);
        });
    });

    Route::group(['prefix' => 'stors', 'as' => 'stors.'], function () {
        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'StorsController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'StorsController@getDataTable']);
        });
    });
    Route::group(['prefix' => 'role', 'as' => 'roles.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'RoleController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'RoleController@getDataTable']);
        });
    });
    Route::group(['prefix' => 'delivery', 'as' => 'delivery.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'DeliveryController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'DeliveryController@getDataTable']);
        });
    });
    Route::group(['prefix' => 'custmoer', 'as' => 'custmoer.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'CustomerController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'CustomerController@getDataTable']);
        });
    });
    Route::group(['prefix' => 'category', 'as' => 'category.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'CategoryController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'CategoryController@getDataTable']);
            Route::get('/activation', ['as' => 'activation', 'uses' => 'CategoryController@activation']);

        });
    });


    Route::group(['prefix' => 'orders', 'as' => 'orders.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'OrderController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'OrderController@getDataTable']);
        });

        Route::group(['prefix' => 'create', 'as' => 'create.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'OrderController@create']);
            Route::post('/', ['as' => 'store', 'uses' => 'OrderController@store']);
        });

        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'OrderController@edit']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'OrderController@update']);
        });


    });


    Route::group(['prefix' => 'locations', 'as' => 'locations.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'LocationController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'LocationController@getDataTable']);
        });

        Route::group(['prefix' => 'create', 'as' => 'create.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'LocationController@create']);
            Route::post('/', ['as' => 'store', 'uses' => 'LocationController@store']);
        });

        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'LocationController@edit']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'LocationController@update']);
        });
        Route::group(['prefix' => 'find', 'as' => 'find.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'LocationController@find']);

        });


    });

    Route::group(['as' => 'admin.'], function () {
        Route::get('/profile', ['as' => 'profile', 'uses' => 'AdminController@index']);
        Route::post('/profile/update', ['as' => 'update.profile', 'uses' => 'AdminController@updateProfile']);
    });

    Route::group(['prefix' => 'settings', 'as' => 'settings.', 'middleware' => 'permission:edit_settings'], function () {
        Route::get('/', ['as' => 'index', 'uses' => 'SettingController@settingsIndex']);
        Route::put('/', ['as' => 'update', 'uses' => 'SettingController@updateSettings']);
        Route::get('/locale/{locale}', ['as' => 'locale', 'uses' => 'SettingController@localeSection']);

    });


    Route::group(['prefix' => 'apps', 'as' => 'apps.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'AppsModelController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'AppsModelController@getDataTable']);
        });

        Route::group(['prefix' => 'create', 'as' => 'create.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'AppsModelController@create']);
            Route::post('/', ['as' => 'store', 'uses' => 'AppsModelController@store']);
        });

        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'AppsModelController@edit']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'AppsModelController@update']);
        });


    });

    Route::group(['prefix' => 'countries', 'as' => 'countries.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'CountryController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'CountryController@getDataTable']);
        });

        Route::group(['prefix' => 'create', 'as' => 'create.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'CountryController@create']);
            Route::post('/', ['as' => 'store', 'uses' => 'CountryController@store']);
        });

        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'CountryController@edit']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'CountryController@update']);
        });


    });

    Route::group(['prefix' => 'userCountries', 'as' => 'userCountries.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'UserCountryController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'UserCountryController@getDataTable']);
        });

        Route::group(['prefix' => 'create', 'as' => 'create.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'UserCountryController@create']);
            Route::post('/', ['as' => 'store', 'uses' => 'UserCountryController@store']);
        });

        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'UserCountryController@edit']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'UserCountryController@update']);
        });


    });


    Route::group(['prefix' => 'sliders', 'as' => 'sliders.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'SlidersController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'SlidersController@getDataTable']);
        });

        Route::group(['prefix' => 'create', 'as' => 'create.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'SlidersController@create']);
            Route::post('/', ['as' => 'store', 'uses' => 'SlidersController@store']);
        });

        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'SlidersController@edit']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'SlidersController@update']);
        });


    });
    Route::group(['prefix' => 'agreements', 'as' => 'agreements.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'SlidersController@index']);
            Route::get('/data', ['as' => 'data', 'uses' => 'SlidersController@getDataTable']);
        });

        Route::group(['prefix' => 'create', 'as' => 'create.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'SlidersController@create']);
            Route::post('/', ['as' => 'store', 'uses' => 'SlidersController@store']);
        });

        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'SlidersController@edit']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'SlidersController@update']);
        });


    });

    Route::group(['prefix' => 'sort', 'as' => 'sort.'], function () {

        Route::group(['prefix' => 'all', 'as' => 'all.'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'SortController@index']);

        });
        Route::group(['prefix' => 'edit', 'as' => 'edit.'], function () {

            Route::put('/category', ['as' => 'category', 'uses' => 'SortController@category']);
            Route::put('/subCategory', ['as' => 'subCategory', 'uses' => 'SortController@subCategory']);
            Route::put('/product', ['as' => 'product', 'uses' => 'SortController@product']);
        });
        Route::group(['prefix' => 'find', 'as' => 'find.'], function () {
            Route::get('/{id}', ['as' => 'index', 'uses' => 'SortController@find']);
            Route::get('/product/{id}', ['as' => 'product', 'uses' => 'SortController@subCategoryProduct']);

        });


    });


});


