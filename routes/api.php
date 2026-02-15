<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
| https://gist.github.com/ahsankhatri/a1bdf8ee8e884fd20ee37dc2730a9619
*/

//Route::middleware('auth:api')->get('/user', function (Request $request) {
//  return $request->user();
//});


//Route::post('send/sms/twilio',function (Request $request){
//
//    $mobile = $request->mobile;
//    $text = $request->body;
//
//
//    $sid = "AC81941e450864bd0a0984d1f092c812be"; // Your Account SID from www.twilio.com/console
//    $token = "394b070697e0a4fbe208e0d0a25a4807"; // Your Auth Token from www.twilio.com/console
//
//    $client = new Twilio\Rest\Client($sid, $token);
//    $message = $client->messages->create(
//        '+'.$mobile, // Text this number
//        [
//            'from' => '+12058989951', // From a valid Twilio number
//            'body' => $text,
//        ]
//    );
//});



Route::get('getDayWithDate/{date}/{lang}', 'API\APIController@getDayWithDate');


Route::group(['prefix' => 'general'], function () {
  Route::get('/splashWithoutAuth', 'API\GeneralController@splashWithoutAuth'); //--
  Route::get('/storeD', 'API\GeneralController@store'); //--
  Route::get('/splashWithAuth', 'API\GeneralController@splashWithAuth');//--
  Route::post('/contacts', 'API\GeneralController@contacts');//--
  Route::get('/usagePolicy', 'API\GeneralController@usagePolicy');//--
  Route::get('/getAllItemName', 'API\GeneralController@getAllItemName');//--
  Route::get('/locations', 'API\GeneralController@locations');//--
  Route::get('/getTimeType/{location_id}', 'API\GeneralController@getTimeType');
  Route::get('/workingTimeNew/{address_id}/{type}', 'API\GeneralController@workingTimeNew');
  Route::get('/workingTimeByOrder/{order_id}', 'API\GeneralController@workingTimeByOrder');
  Route::post('/isShow', 'API\GeneralController@isShow');
  Route::get('/workingTimeNewByOrder/{order_id}', 'API\GeneralController@workingTimeNewByOrder');

  Route::group(['prefix' => 'places'], function () {
    Route::get('/index', 'API\GeneralController@places_index');
  });

});

Route::group(['prefix' => 'orders'], function () {
  Route::post('/check/cart', 'API\OrdersController@CheckCart');//--
  Route::post('/store', 'API\OrdersController@store');//--
  Route::post('/update', 'API\OrdersController@update');//--
  Route::post('/delete', 'API\OrdersController@delete');//--
  Route::post('/check/promo', 'API\OrdersController@checkPromo');//--
  Route::post('/addNote', 'API\OrdersController@addNote');//--
  Route::get('/offline', 'API\OrdersController@offline');//--
  Route::get('/online', 'API\OrdersController@online');//--
  Route::get('getSpacific/{id}', 'API\OrdersController@getSpacific');//--

});


Route::group(['prefix' => 'items'], function () {
  Route::get('/index/{category_id}', 'API\ItemsController@index');//--
  Route::get('/search', 'API\ItemsController@search');//--
  Route::get('/getSpacific/{id}', 'API\ItemsController@getSpacific');//--


});
Route::group(['prefix' => 'category'], function () {
  Route::get('/index', 'API\CategoryController@index');//--
  Route::get('sub/{id}', 'API\CategoryController@getSubCategory');//--


});

Route::group(['prefix' => 'sliders'], function () {
  Route::get('/index', 'API\SlidersController@index');
});

Route::group(['prefix' => 'slidersOffer'], function () {
  Route::get('/all', 'API\SliderOfferController@GetSlider');

});

Route::group(['prefix' => 'customer'], function () {
  Route::post('/login', 'API\CustomerController@login');//--
  Route::post('/resend/code', 'API\CustomerController@resendCode');//--
  Route::post('/activation', 'API\CustomerController@activation');//--
  Route::post('/change/language', 'API\CustomerController@changeLanguage');//--
  Route::post('/refresh/token', 'API\CustomerController@refreshDeviceToken');//--
  Route::post('/favUnFav', 'API\CustomerController@favUnFav');//--
  Route::get('/getFav', 'API\CustomerController@getFav');//--
  Route::get('/locations', 'API\CustomerController@locations');//--
//
  Route::post('/location/delete', 'API\CustomerController@deleteLocation');//--
  Route::get('/notification/all', 'API\CustomerController@getNotification');//--


  Route::get('/places/all', 'API\CustomerController@getCustomerPlaces');//--

  Route::post('/location/new/add', 'API\CustomerController@addLocation');//--
  Route::post('/location/new/update', 'API\CustomerController@updateLocation');//--


  Route::post('/change/mobile', 'API\CustomerController@EditMobile');//--
  Route::post('/resend/new/code', 'API\CustomerController@ResendActivationCodeChange');//--
  Route::post('/new/activation', 'API\CustomerController@Activation_edit');//--



});

Route::group(['prefix' => 'delivery'], function () {
  Route::post('/login', 'API\deliveryController@Login');
  Route::get('/orders/{type}', 'API\deliveryController@orders');
  Route::get('/order/{id}', 'API\deliveryController@order');
  Route::post('updateDeliveryStatus', 'API\deliveryController@updateDeliveryStatus');
  Route::post('/fetchedUpdate', 'API\deliveryController@fetchedUpdate');
  Route::get('/incompleteItems', 'API\deliveryController@incompleteItems');
  Route::post('/addUpdateLocation', 'API\deliveryController@addUpdateLocation');
  Route::get('/pazar/locations', 'API\deliveryController@locations');


  Route::post('/order/fetchedUpdate', 'API\deliveryController@fetchedOrderItem');
  Route::post('/order/invoice/add', 'API\deliveryController@AddInvoiceOrders');

  Route::post('/customer/wallet', 'API\deliveryController@CustomerWallet');

  Route::post('/amount/order', 'API\deliveryController@DeliveryAmount');
  Route::get('/customer/places', 'API\deliveryController@placesIndex');
  Route::post('/customer/places/update', 'API\deliveryController@updateLocation');

});



