<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\API\Http\Middleware\LanguageMiddleware;
use Modules\API\Http\Middleware\TimezoneMiddleware;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/api', function (Request $request) {
    return $request->user();
});
Route::get('test', function () {
    return \App\Items::where('name->ar', 'like', '%ص%')->get();
});

Route::group(['prefix' => 'sulalaItems'], function () {

    Route::post('/import', ['as' => 'sulalaItem-import', 'uses' => 'ItemController@sulalaItemsImport']);
});
Route::group(['prefix' => '', 'as' => '', 'middleware' => LanguageMiddleware::class], function () {


    Route::group(['prefix' => 'auth'], function () {
        Route::post('/logout', ['as' => 'login', 'uses' => 'Auth\LoginController@logout']);
        Route::post('/login', ['as' => 'login', 'uses' => 'Auth\LoginController@login']);
        Route::post('/re_login', ['as' => 'login', 'uses' => 'Auth\LoginController@re_login']);
        Route::post('/register', ['as' => 'register', 'uses' => 'Auth\RegisterController@register']);


        Route::group(['prefix' => 'code'], function () {

            Route::post('/send', ['as' => 'send-code', 'uses' => 'Auth\ResetPasswordController@sendCode']);
            Route::post('/verify', ['as' => 'verify-code', 'uses' => 'Auth\ResetPasswordController@verifyCode']);
        });
    });




    Route::group(['prefix' => 'delivery' , 'namespace' => 'Delivery'], function () {

        Route::post('/login', ['as' => 'login', 'uses' => 'LoginController@login']);
        Route::post('/re_login', ['as' => 'login', 'uses' => 'LoginController@re_login']);

        Route::group(['prefix' => 'order', 'middleware' => 'auth:delivery-api'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'OrderController@index']);
            Route::put('/{id}', ['as' => 'show', 'uses' => 'OrderController@update']);
            Route::get('/{id}', ['as' => 'show', 'uses' => 'OrderController@show']);
            Route::put('update_status/{id}', 'OrderController@updateStatus');

        });
      Route::group(['prefix' => 'places', 'middleware' => 'auth:delivery-api'], function () {
          Route::get('/', ['as' => 'show', 'uses' => 'OrderController@places']);

        });

        Route::group(['prefix' => 'order-item', 'middleware' => 'auth:delivery-api'], function () {
            Route::get('/', ['as' => 'all', 'uses' => 'OrderItemController@index']);
            Route::put('/{id}', ['as' => 'update', 'uses' => 'OrderItemController@update']);
            Route::get('/inCompleteItems', ['as' => 'update', 'uses' => 'OrderItemController@inCompleteItems']);
        });

    });

    Route::group(['prefix' => 'config'], function () {

        Route::group(['prefix' => 'country', 'as' => 'country'], function () {
            Route::get('/', ['as' => 'all', 'uses' => 'ConfigController@getCountries']);
            Route::get('/{id}', ['as' => 'all', 'uses' => 'ConfigController@getCountryConfig']);

        });

    });

    Route::group(['prefix' => 'home'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'HomeController@index']);

    });

    Route::group(['prefix' => 'category'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'CategoryController@index']);
        Route::get('/{id}', ['as' => 'all', 'uses' => 'CategoryController@show']);

    });


    Route::group(['prefix' => 'sub-category'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'SubCategoryController@index']);
        Route::get('/{id}', ['as' => 'all', 'uses' => 'SubCategoryController@show']);

    });
    Route::group(['prefix' => 'v1'], function () {
    Route::group(['prefix' => 'category'], function () {
        Route::get('/', [ \Modules\API\Http\Controllers\v1\CategoryController::class, 'index']);
        Route::get('/{id}', [ \Modules\API\Http\Controllers\v1\CategoryController::class,'show']);

    });
    Route::group(['prefix' => 'sub-category'], function () {
        Route::get('/', [\Modules\API\Http\Controllers\v1\SubCategoryController::class,'index']);
        Route::get('/{id}', [\Modules\API\Http\Controllers\v1\SubCategoryController::class,'show']);

    });

        Route::group(['prefix' => 'search'], function () {
            Route::get('/keyword',[\Modules\API\Http\Controllers\v1\ItemController::class,'keyword']);
            Route::get('/data', [\Modules\API\Http\Controllers\v1\ItemController::class,'search']);

        });
    });

    Route::group(['prefix' => 'location'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'LocationController@index']);
        Route::get('/{id}', ['as' => 'all', 'uses' => 'LocationController@show']);
    });

    Route::group(['prefix' => 'working_time', 'middleware' => 'auth:customer-api'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'WorkingTimeController@index']);
//        Route::get('/{id}', ['as' => 'all', 'uses' => 'WorkingTimeController@show']);
    });


    Route::group(['prefix' => 'customer', 'middleware' => 'auth:customer-api'], function () {
        Route::put('/refreshToken', ['as' => 'all', 'uses' => 'CustomerController@refreshToken']);
        Route::put('/', ['as' => 'all', 'uses' => 'CustomerController@newUpdate']);
        Route::put('/update/mobile', ['as' => 'all', 'uses' => 'CustomerController@updateMobile']);
        Route::group(['prefix' => 'address'], function () {
            Route::get('/', ['as' => 'all', 'uses' => 'CustomerAddressController@index']);
            Route::get('/{id}', ['as' => 'all', 'uses' => 'CustomerAddressController@show']);
            Route::put('/{id}', ['as' => 'all', 'uses' => 'CustomerAddressController@update']);
            Route::delete('/{id}', ['as' => 'all', 'uses' => 'CustomerAddressController@delete']);
            Route::post('/', ['as' => 'all', 'uses' => 'CustomerAddressController@store']);

        });
        Route::group(['prefix' => 'favorites'], function () {
            Route::get('/', ['as' => 'all', 'uses' => 'CustomerFavoriteController@index']);
            Route::put('/{id}', ['as' => 'all', 'uses' => 'CustomerFavoriteController@update']);
            Route::delete('/{id}', ['as' => 'all', 'uses' => 'CustomerFavoriteController@delete']);
            Route::post('/', ['as' => 'all', 'uses' => 'CustomerFavoriteController@store']);

        });


    });
    Route::group(['prefix' => 'item'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'MarketController@index']);
        Route::get('/{id}', ['as' => 'all', 'uses' => 'ItemController@show']);


    });
    Route::group(['prefix' => 'search'], function () {
        Route::get('/keyword', ['as' => 'all', 'uses' => 'ItemController@keyword']);
        Route::get('/data', ['as' => 'all', 'uses' => 'ItemController@search']);

    });
    Route::group(['prefix' => 'brand'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'BrandController@index']);
        Route::get('/{id}', ['as' => 'all', 'uses' => 'BrandController@show']);

    });
    Route::group(['prefix' => 'group'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'GroupController@index']);
        Route::get('/{id}', ['as' => 'all', 'uses' => 'GroupController@show']);

    });

    Route::group(['prefix' => 'main'], function () {
        Route::get('/splashScreen', [ 'uses' => 'MainController@splashScreen']);

    });



    Route::group(['prefix' => 'order', 'middleware' => 'auth:customer-api'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'OrderController@index']);
        Route::get('/{id}', ['as' => 'all', 'uses' => 'OrderController@show']);
        Route::put('/{id}', ['as' => 'all', 'uses' => 'OrderController@update']);
        Route::delete('/{id}', ['as' => 'all', 'uses' => 'OrderController@delete']);
        Route::post('/', ['as' => 'all', 'uses' => 'OrderController@store']);
        Route::post('/check', ['as' => 'all', 'uses' => 'OrderController@check']);

        Route::group(['prefix' => 'promo'], function () {
            Route::post('/check', ['as' => 'all', 'uses' => 'OrderController@checkPromo']);
        });
    });
    Route::group(['prefix' => 'notification','middleware' => 'auth:customer-api'], function () {
        Route::get('/', ['as' => 'all', 'uses' => 'CustomerNotificationController@index']);
        Route::put('/{id}', ['as' => 'all', 'uses' => 'CustomerNotificationController@update']);


    });

});
