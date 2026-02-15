<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Middleware\LanguageMiddleware;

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


Route::group(['prefix' => 'admin', 'as' => 'admin', 'middleware' => LanguageMiddleware::class], function () {
    Route::post('login', ['as' => 'login', 'uses' => 'AuthController@login']);
    Route::get('logout', ['as' => 'logout', 'uses' => 'AuthController@logout']);
    Route::get('refresh', ['as' => 'refresh', 'uses' => 'AuthController@refresh']);
    Route::resource('language', 'LanguageController');
    Route::get('order/print/{id}', 'OrderController@print');
    Route::get('home', 'HomeController@index');
//    Route::group([],function () {
    Route::group(['prefix' => 'report'], function () {
        Route::post('customers', ['as' => 'customers', 'uses' => 'ReportController@customers']);
        Route::post('orders', ['as' => 'orders', 'uses' => 'ReportController@orders']);
        Route::post('sales', ['as' => 'orders', 'uses' => 'ReportController@sales']);
        Route::post('purchases', ['as' => 'orders', 'uses' => 'ReportController@purchases']);

    });
    Route::group(['middleware' => 'auth:' . USER_GUARD], function () {
//        Route::resource('category', 'CategoryController');

        Route::get('home', 'HomeController@index');


        Route::group(['prefix' => 'profile'], function () {
            Route::post('country', ['as' => 'country', 'uses' => 'AdminController@changeCountry']);

        });

        Route::group(['prefix' => 'notification'], function () {
            Route::get('/', ['as' => 'index', 'uses' => 'NotificationController@index']);
            Route::get('/latest', ['as' => 'latest', 'uses' => 'NotificationController@latestNotification']);
            Route::post('send', ['as' => 'send', 'uses' => 'NotificationController@send']);
            Route::post('send-notify', ['as' => 'send', 'uses' => 'NotificationController@sendNotify']);
        });


        resource_routes('customer', 'CustomerController');

        Route::group(['prefix' => 'config'], function () {
            Route::get('/', 'ConfigController@fetchConfig');
            Route::get('/places', 'ConfigController@fetchPlaces');
            Route::put('/', 'ConfigController@updateConfig');
        });

        resource_routes('order', 'OrderController', function ($controller) {
            Route::put('check/{id}/{barcode}', 'OrderController@checkQuantity');
            Route::patch('update_status/{id}', 'OrderController@updateStatus');
        });

        resource_routes('order-item', 'OrderItemController', function ($controller) {
            Route::patch('{id}/quantity', "$controller@updateQuantity");
        });

        resource_routes('category', 'CategoryController', function ($controller) {
            Route::patch('order/list', "$controller@order");
            Route::POST('sub-category/import', "$controller@subCategoryImport");
        });

        resource_routes('sub-category', 'SubCategoryController', function ($controller) {
            Route::patch('order/list', "$controller@order");
        });

        resource_routes('item', 'ItemController', function ($controller) {
            Route::patch('order/list', "$controller@order");
            Route::get('{id}/preview', "$controller@preview");
            Route::get('group/items', "$controller@groupItems");
            Route::put('table/{id}', "$controller@updateTableInput");
            Route::post('excel_create', "$controller@excelCreateItem");
            Route::post('excel/import', "$controller@itemImport");
            Route::get('{id}/sub-category/items', "$controller@marketSubCategory");

        });

        resource_routes('store-item', 'StoreItemController',function ($controller){
            Route::post('sulala-items/import', "$controller@sulalaItemsImport");
        });


        resource_routes('store-item-transaction', 'StoreItemTransactionController', function ($controller) {
            Route::GET('{id}/{location_id}', "$controller@transactions");
            Route::patch('transactions/types', "$controller@transactionsTypes");
        });


//        resource_routes('store-item-transaction', 'StoreItemTransactionController');
//        Route::group(['prefix' => 'store-item-transaction'], function () {
//            Route::GET('{id}/{location_id}/transactions', "StoreItemTransactionController@transactions");
//        });


        resource_routes('feature', 'FeatureController');

        resource_routes('brand', 'BrandController');

        resource_routes('offer-slider', 'OfferSliderController');

        resource_routes('slider', 'SliderController');

        resource_routes('address', 'AddressController');

        resource_routes('work-time', 'WorkTimeController', function () {
            Route::patch('daily/{id}', "WorkTimeController@updateDaily");
            Route::patch('status/{id}', "WorkTimeController@updateTimeStatus");
            Route::patch('today/tomorrow', "WorkTimeController@workingTimes");
        });

        Route::resource('country', 'CountryController');
        Route::resource('app', 'AppController');
        Route::resource('delivery', 'DeliveryController');

        resource_routes('location', 'LocationController', function () {
            Route::put('{id}/update/points', "LocationController@updatePoints");
            Route::patch('{id}/category/order', "LocationController@orderPlaceCategories");
            Route::patch('{id}/reset/times', "LocationController@resetTimes");
            Route::get('{id}/working-times', "LocationController@workingTimes");
        });

        resource_routes('role', 'RoleController');
        resource_routes('chat-message', 'ChatMessageController', function () {
            Route::patch('room/notification', "ChatMessageController@newRoom");

        });

        resource_routes('products-group', 'ProductsGroupController', function () {
            Route::post('{id}/products/add', "ProductsGroupController@addProductsToGroup");
            Route::patch('{id}/order', "ProductsGroupController@orderProducts");

        });

        resource_routes('piece', 'PieceController', function ($controller) {
            Route::patch('order/list', "$controller@order");
        });

        resource_routes('piece-item', 'PieceItemController', function ($controller) {
            Route::patch('order/list', "$controller@order");
        });

        Route::resource('promo', 'PromoController');
        Route::resource('admin', 'AdminController');

        resource_routes('store', 'StoreController', function ($controller) {
            Route::post('/uploadRandomAmount', "$controller@uplodRandomAmount");
            Route::post('/uploadItemPrice', "$controller@uploadItemPrice");
        });

        Route::resource('sub-category', 'SubCategoryController');


//        resource_routes('item', 'ItemController', function ($controller) {
//            Route::patch('market/', "$controller@marketSubCategory");
//        });
//        Route::resource('item', 'ItemController');



    });
//
});

