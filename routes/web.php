<?php

//use App\Customer;
//use App\AppsCountry;
//use App\AppsModel;
//
//
///*
//|--------------------------------------------------------------------------
//| Web Routes
//|--------------------------------------------------------------------------
//|
//| Here is where you can register web routes for your application. These
//| routes are loaded by the RouteServiceProvider within a group which
//| contains the "web" middleware group. Now create something great!
//
//https://www.facebook.com/mhmd19844/videos/806184449756535/
//
//https://www.facebook.com/100009337278334/videos/2258962004425020/
//|
//*/
//Route::get('/testii','web\ReportsController@UExportItems');
//
//
//Route::get('testCustomer',function (){
//
//    /*$api_key = 'fe586f1d9b1cf3de37596c7903141beb';                                             //ضع المفتاح الخاص بك الموجود بحسابك هنا
//    $text =  'مرحبا';
//    $sentto = "+905527019445";                        //رقم الموبايل المستلم للرسالة
//    $json = array("api_key" => $api_key, "title" => "تجريب" , "text" => $text, "sentto" => $sentto);
//
//    //$json = json_encode($data);
//    $ch = curl_init('https://www.turkeysms.com.tr/api/v2/gonder/add-content');
//    $header = array('Content-Type: application/json');
//    curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
//    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//    curl_setopt($ch, CURLOPT_POST, 1);
//    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
//    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//    $result = curl_exec($ch);
//    curl_close($ch);
//
//    return $result;*/
//
//
//    $cu = Customer::where('id',3111)->first();
//    $appp = AppsModel::where('id',AppsCountry::where('country_id',$cu->country_id)->first()->apps_id)->first();
//    if($appp->code == 158566684314){
//        dd('Jina');
//    }elseif($appp->code == 15869594323){
//        dd('Meera');
//    }
//
//});
//
use Illuminate\Support\Facades\Route;

Route::get('/send/delvriey', function () {
    $messageDelivery = ['save'=> false ,
        'title'=>trans('lang.alert'),
        'body' => __('lang.order_updated_to_marker_body')];
    send_notification_for_deliveries($messageDelivery,\App\DeliveryTeam::find(58));
    dd('te');
});
Route::get('/admin-vue/{id?}/{d?}/{f?}/{s?}', function () {

    return view('router');
});
Route::get('/testItem', function (\Illuminate\Http\Request $request) {
//       $items = \App\Items::where('country_id',14)->whereHas('market', function($query) {
//         $query->where('sub_category_id', null);
//     })->get();

       $items = \App\Items::where('country_id',14)->get();
    $items = (\Modules\Admin\Http\Resources\ItemTestResource::collection($items))->toArray($request);


    return view('Admin.Reports.Exports.items2', [
        'items' => $items
    ]);
});
Route::get('/testItem2', function (\Illuminate\Http\Request $request) {
//       $items = \App\Items::where('country_id',14)->whereHas('market', function($query) {
//         $query->where('sub_category_id', null);
//     })->get();

    $items = \App\Items::where('country_id',14)->where('name_ar','!=',null)->where('id'  , '<=' ,5774)->get();


    foreach ($items as $item) {
      if ($item->name_ar){
          $array = [
              'name' =>  (array('ar' => $item->name_ar, 'en' => $item->name_tr, 'tr' => $item->name_tr)),
//            'description' => (array('ar' => $item->details_ar, 'en' => $item->details_tr, 'tr' => $item->details_tr)),
              'unit' => (array('ar' => $item->unit_name_ar, 'en' => $item->unit_name_tr, 'tr' => $item->unit_name_tr))
          ];
dd($array);
          $item->update($array);
      }

    }
});


//function prepareJsonQuery($field, $operand, $delimiter)
//{
////    dd($field);
//    $fields = explode('->', $field);
//    $txt = 'json_contains(';
//    foreach ($fields as $i => $nestedField) {
//        if ($i == 0)
//            $txt .= "`$nestedField`->'$.";
//        else {
//            if ($i == (count($fields) - 1))
//                $txt .= '"' . $nestedField . '"';
//            else
//                $txt .= '"' . $nestedField . '".';
//        }
//    }
//    $txt .= "', ?) $delimiter";
////        json_contains(`data`->'$."location"."id"."name"', ?)
//    dd($txt, $fields, $operand, $delimiter);
//
////        where json_contains(`data`->'$."location"."id"', ?)
//}

Route::get('/files/{id}', function ($id) {

    $file = storage_path() . "/app/uploads/files/$id";


    $headers = array(
        'Content-Type: application/pdf',
    );

    return response()->download($file, $id, $headers);
});

//Route::get('/items/price/update', function () {
//
//  $models=   \Modules\Admin\Entities\Item::where('country_id',17)->where('price',0)->get()->map(function ($item){
//      $sulalaItem=  \App\SulalaItem::where('barcode',$item->barcode)->first();
//      if ($sulalaItem)
//      $item->update([
//          'unit'=>json_encode(['ar'=>$sulalaItem->unit,'en'=>$sulalaItem->unit]),
//          'price'=>$sulalaItem->price,
//      ]);
//  });
//    dd('true');
//
//
//
//
//});
//
//Route::get('/items/market/create', function () {
//
//    $models=   \Modules\Admin\Entities\Item::where('country_id',17)->get(['id as item_id','category_id','sub_category_id']);
//    \App\Market::insert(collect($models)->toArray());
//    dd('true');
//
//
//
//
//});

//Route::get('/items/deactivate/update', function () {
//
//    $models=   \App\SulalaItem::where('quantity','<',5)->get();
//
//    \Modules\Admin\Entities\Item::where('country_id',17)->whereIn('barcode',collect($models)->pluck('barcode')->toArray())->update([
//       'active'=>0
//    ]);
//    dd('true');
//
//
//
//
//});

Route::get('/excel/{id}', function ($id) {

    $file = storage_path() . "/app/public/excel/5/$id";


    $headers = array(
        'Content-Type: application/pdf',
    );

    return response()->download($file, $id, $headers);
});
Route::get('/testExcel', function () {
   return  \Maatwebsite\Excel\Facades\Excel::import(new \App\Exports\Admin\ItemPriceImport() , public_path('item.xlsx'));
});
Route::get('/test', function () {
//    dd(\App\User::query()->take(8)->get());
//    $ref = "collection:apps/1/collection:countries/1/collection:locations/2/collection:places/1";
//    $ref = "apps/1/countries/1/locations/2/places/1";
//
//    $repo = app()->make(\Modules\Core\Repositories\FirestoreRepository::class);
//    $newRef = $repo->update($ref, [
//        'id' => 575444,
//        'name' => 'newplace'
//    ]);
//    dd($newRef,$repo->get($ref));
//    dd($newRef->create([
//        'path' => 'messages',
//
//        'id' => 22,
//        'name' => 'newplace'
//    ]));
//    $tmp = \App\Orders::whereJsonContains('data->location->id', 204)->toSql();
//
//    prepareJsonQuery('data->location->id', '=', $tmp);
//    dd($tmp);



//    $features = \App\Features::all();
//    foreach ($features as $feature) {
//        $array = [
//            'name' =>  (array('ar' => $feature->name_ar, 'en' => $feature->name_tr, 'tr' => $feature->name_tr)),
//            'image' =>  (array('ar' => $feature->image_ar, 'en' => $feature->image_tr, 'tr' => $feature->image_tr)),
//        ];
//        $feature->update($array);
//    }
//    $brands = \App\Brands::all();
//    foreach ($brands as $brand) {
//        $array = [
//            'name' => (array('ar' => $brand->name_ar, 'en' => $brand->name_tr, 'tr' => $brand->name_tr)),
//        ];
//        $brand->update($array);
//    }

//    $locations = \App\Locations::withTrashed()->get();;
//    foreach ($locations as $location) {
//        $array = [
//            'name' => (array('ar' => $location->name_ar, 'en' => $location->name_tr, 'tr' => $location->name_tr))
//        ];
//        $location->update($array);
//    }

//    $countries = \App\Country::all();
//    foreach ($countries as $country) {
//        $array = [
//            'name' => (array('ar' => $country->name_ar, 'en' => $country->name_ar, 'tr' => $country->name_tr)),
//            'currency' =>(array('ar' => $country->p_currency, 'en' => $country->s_currency, 'tr' => $country->s_currency)),
//            'notification_text' => null
//        ];
//        $country->update($array);
//    }
//    $categories = \App\Category::all();
//    foreach ($categories as $category) {
//        $array = [
//            'name' =>  (array('ar' => $category->name_ar, 'en' => $category->name_tr, 'tr' => $category->name_tr)),
//            'image_small'=>$category->p_image_sm,
//            'image_large'=>$category->p_image,
//
//        ];
//        $category->update($array);
//    }


//        $sub_categories = \App\SubCategory::all();
//    foreach ($sub_categories as $sub_category) {
//        $array = [
//            'name' => json_encode(array('ar' => $sub_category->name_ar, 'en' => $sub_category->name_tr, 'tr' => $sub_category->name_tr)),
//
//
//        ];
//        $sub_category->update($array);
//    }


//        $transactions = \App\transactions::all();
//    foreach ($transactions as $transaction) {
//        $array = [
//            'name' => json_encode(array('ar' => $transaction->name_ar, 'en' =>  $transaction->name_tr, 'tr' => '')),
//
//
//        ];
//        $transaction->update($array);
//    }

//
//    $items = \Modules\Admin\Entities\Item::whereNotNull('name_tr')->where('country_id' , 14 )->get();
////    dd($items);
//    foreach ($items as $item) {
////        dd($item);
//        $array = [
//
//            'name' =>  (array('ar' => $item->name_ar, 'en' => $item->name_tr, 'tr' => $item->name_tr)),
////            'description' => (array('ar' => $item->details_ar, 'en' => $item->details_tr, 'tr' => $item->details_tr)),
//            'unit' => (array('ar' => $item->unit_name_ar, 'en' => $item->unit_name_tr, 'tr' => $item->unit_name_tr))
//
//        ];
//        $item->update($array);
//    }


//    $tranactios = \App\StoreItemTransactions::get()->groupBy(['item_id','location_id']);
//
//    foreach ($tranactios as $tranaction){
//
//        foreach ($tranaction as $trns){
//
//            $d = collect($trns)->whereIn('transaction_type_id',[2,6,7,9,10])->sum('amount');
//            $a = collect($trns)->whereIn('transaction_type_id',[3,4,5,8,11])->sum('amount');
//
//            \App\StoreItem::updateOrCreate(
//                ['item_id' => $trns[0]->item_id, 'location_id' => $trns[0]->location_id],
//                ['amount' => $a - $d ]
//            );
//        }
//
//    }
//        $items = \Modules\Admin\Entities\Item::where('country_id',1)->where('category_id',2)->get();
//    foreach ($items as $item) {
//
//                    \App\Market::create(
//                ['item_id' =>$item['id'], 'category_id' => 133 , 'sub_category_id'=>432]
//
//            );
//    }

//        $items = \Modules\Admin\Entities\Item::where('brands_id',8)->get();
//    foreach ($items as $item) {
//
//        $item->update(['brands_id'=>null]);
//    }


});

Route::prefix('/image')->group(function () {
    Route::post('/upload', ['as' => 'upload.image', 'uses' => 'image\ImageController@upload_image']);
    Route::post('/delete', ['as' => 'delete.image', 'uses' => 'image\ImageController@delete_image']);
    Route::get('/{size}/{id}', ['as' => 'image', 'uses' => 'image\ImageHandler@getPublicImage']);
    Route::get('/{id}/download/image', ['as' => 'download.image', 'uses' => 'image\ImageHandler@downloadPublicImage']);
    Route::get('/limit/{size}/{id}', ['as' => 'image', 'uses' => 'image\ImageHandler@getImageResize']);
    Route::get('/{id}', ['as' => 'image', 'uses' => 'image\ImageHandler@getDefaultImage']);
});

Route::view('/w', 'welcome');
Route::get('/test/{lat}/{lng}', 'web\TestController@test');
Route::get('addTrans', 'web\TestController@addTrans');
Route::get('testUpdate', 'web\TestController@testUpdate');
Route::get('/test/wer', 'web\TestController@SMS');

Route::get('export', 'web\TestController@export');
Route::get('addAreaPric', 'web\TestController@addAreaPric');
Route::get('orderUpdateSatat', 'web\TestController@orderUpdateSatat');
Route::get('sendNotifyToUser', 'web\NotificationController@sendNotifyToUser');
Route::get('iOS', 'web\TestController@iOS2');
Route::get('resetLocationsCustomers', 'web\LocationsController@resetLocationsCustomers');

Route::get('/', 'HomeController@index');
Route::get('testsData', 'HomeController@testsData');
Route::get('telgrame', 'HomeController@telgrame');
Route::get('testFcm', 'web\NotificationController@sendByLarvelFcm');
Route::get('dailyOrderReport', 'HomeController@dailyOrderReport');
Route::get('ordersTimeNotification', 'web\NotificationController@ordersTimeNotification');
Route::get('testprint', 'web\TestController@testprint');
Route::get('testSms', 'API\CustomerController@testSms');
Route::get('privacyPolicyAr', function () {
    return view('privacypolicy_ar');
});
Route::get('privacyPolicyTr', function () {
    return view('privacypolicy_tr');
});

//Route::get('addAllOrder', 'HomeController@addAllOrder') ;
/*function () {
    if(\Illuminate\Support\Facades\Auth::check()){
        redirect(route('home'));
    }else{
        return view('auth.login');
    }*/
//return view('auth.login');
//});

Route::get('lang/{lang}', ['as' => 'lang.switch', 'uses' => 'web\LangController@switchLang']);

Route::get('bill', function () {
    return view('billing');
});
Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('printBilling/{id}', 'web\OrdersController@printBilling');
Route::get('printBillings', 'web\OrdersController@printBillings');


Route::group(['middleware' => ['auth', 'web']], function () {

    Route::group(['prefix' => 'uplode-item'], function () {
        Route::get('/all', 'web\UplodeItemPriceController@index')->name('uplode-item.all') ;
        Route::post('/store', 'web\UplodeItemPriceController@store')->name('uplode-item.store')  ;

    });
    Route::group(['prefix' => 'uplode-random-amount'], function () {
        Route::get('/all', 'web\UplodeRandomAmountController@index')->name('uplode-random-amount.all') ;
        Route::post('/store', 'web\UplodeRandomAmountController@store')->name('uplode-random-amount.store')  ;

    });

    Route::post('update/app/close/day', 'HomeController@UpdateCloseDay')->name('app.update.close.day');
    Route::get('view/app/social', 'HomeController@ViewSocial')->name('app.view.social');
    Route::post('update/app/social', 'HomeController@UpdateSocial')->name('app.update.social');

    Route::get('view/app/close/apps', 'HomeController@ViewCloseApp')->name('app.view.close_app')->middleware('permission:close_the_application');
    Route::post('update/close/apps', 'HomeController@UpdateCloseApp')->name('app.update.close_app');

    Route::group(['prefix' => 'notification'], function () {
        Route::get('/view', 'web\NotificationController@index')->name('notification.view')->middleware('permission:alerts_management');
        Route::get('/edit', 'web\NotificationController@edit')->name('notification.edit')->middleware('permission:alerts_management');
        Route::post('/send', 'web\NotificationController@Send')->name('notification.send');
        Route::post('/storUserNotify', 'web\NotificationController@storUserNotify')->name('notification.storUserNotify');
        Route::post('/ajax/send', 'web\NotificationController@SendAjax')->name('notification.ajax.send')->middleware('permission:customer_send_notification');
    });


    Route::group(['prefix' => 'userCountry'], function () {
        Route::get('/index', 'web\UserCountryController@index')->name('userCountry.index');
        Route::get('/all', 'web\UserCountryController@all')->name('userCountry.all');

        Route::get('/add', 'web\UserCountryController@add')->name('userCountry.add');
        Route::post('insert', 'web\UserCountryController@insert')->name('userCountry.insert');

        Route::get('/edit/{id}', 'web\UserCountryController@show')->name('userCountry.edit');
        Route::post('update/{id}', 'web\UserCountryController@update')->name('userCountry.update');

        Route::post('activation', 'web\UserCountryController@activation')->name('userCountry.activation');
        Route::post('delete', 'web\UserCountryController@delete')->name('userCountry.delete');
        Route::post('activation/all', 'web\UserCountryController@activation_all')->name('userCountry.activation.all');
        Route::post('delete/all', 'web\UserCountryController@delete_all')->name('userCountry.delete.all');
    });

    Route::group(['prefix' => 'system'], function () {
        Route::get('/edit', 'HomeController@edit')->name('agreement.edit');
        Route::post('update', 'HomeController@update')->name('agreement.update');
        Route::get('/location/edit', 'HomeController@EditLocations')->name('system.location.edit');
        Route::post('/location/update', 'HomeController@UpdateLocations')->name('system.location.update');


        /******** Test ******************************/
        //Route::get('/location/test/edit/{type}', 'web\TestController@EditLocations')->name('system.location.test.edit');


        /******** New ******************************/
        Route::get('/locations/view', 'web\LocationsController@ViewLocation')->name('system.locations.view')->middleware('permission:district_management');

        Route::get('/locations/add', 'web\LocationsController@showAddForm')->name('system.locations.add');
        Route::post('/locations/insert', 'web\LocationsController@Store')->name('system.locations.insert');

        Route::get('/locations/edit/{id}', 'web\LocationsController@showEditForm')->name('system.locations.edit');
        Route::post('/locations/update/{id}', 'web\LocationsController@Update')->name('system.locations.update');

        Route::post('locations/activation', 'web\LocationsController@activation')->name('system.locations.activation');
        Route::post('locations/delete', 'web\LocationsController@delete')->name('system.locations.delete');

        /******************* Data *************************/
        Route::get('/locations/data/edit/{type}', 'web\LocationsController@EditLocations')->name('system.locations.data.edit');
        Route::post('/locations/data/update/{type}', 'web\LocationsController@UpdateLocations')->name('system.locations.data.update');


        ///////////////SMS///////////////
        Route::get('/sms/send', 'web\SmsController@SMS')->name('system.sms.send')->middleware('permission:customer_send_message');
        Route::post('/sms/send/modal', 'web\SmsController@SendModal')->name('system.sms.modal.send')->middleware('permission:customer_send_message');
        Route::post('/sms/send', 'web\SmsController@Send')->name('system.sms.post.send');
        Route::post('/sms/send/ajax', 'web\SmsController@SendAjax')->name('system.sms.post.ajax.send');
    });

    Route::group(['prefix' => 'reports'], function () {
        Route::view('/all', 'Admin.Reports.view')->name('reports.view');
        Route::get('/invoice', 'web\ReportsController@ViewInvoice')->name('reports.invoice')->middleware('permission:orders_and_distribution');
        Route::post('/export/invoice', 'web\ReportsController@ExportInvoice')->name('reports.export.invoice');
        Route::post('/export/invoice/address', 'web\ReportsController@ExportInvoiceAddress')->name('reports.export.invoice.address');


        Route::get('/export/items', 'web\ReportsController@ExportItems')->name('reports.export.items');
        Route::get('/export/units', 'web\ReportsController@ExportUnits')->name('reports.export.units');
        Route::post('/export/orders', 'web\ReportsController@ExportOrders')->name('reports.export.orders');
        Route::post('/export/orders/items', 'web\ReportsController@ExportOrdersItems')->name('reports.export.orders.items');

    });

    Route::group(['prefix' => 'invoices'], function () {
        Route::get('/view', 'web\InvoicesController@index')->name('invoices.view');
        //Route::get('/view/{date}' , 'web\InvoicesController@index')->name('invoices.view.search');
        Route::get('/view/{date}', 'web\InvoicesController@index')->name('invoices.view.search');
        Route::post('/view', 'web\InvoicesController@viewInvoice')->name('invoices.view.searchAjax');

        Route::get('/print/{date}', 'web\InvoicesController@print')->name('invoices.print');

        Route::post('/search', 'web\InvoicesController@Search')->name('invoices.search');
    });

    Route::group(['prefix' => 'promo', 'middleware' => ['permission:promo_code_management']], function () {
        Route::get('/all', 'web\PromoController@index')->name('promo.view');
        Route::view('/add', 'Admin.Promo.add')->name('promo.add');
        Route::post('insert', 'web\PromoController@insert')->name('promo.insert');
        Route::get('/edit/{id}', 'web\PromoController@show')->name('promo.edit');
        Route::post('update/{id}', 'web\PromoController@update')->name('promo.update');
        Route::post('delete', 'web\PromoController@delete')->name('promo.delete');
        Route::post('activation', 'web\PromoController@activation')->name('promo.activation');
        Route::post('details', 'web\PromoController@details')->name('promo.details');

    });


    Route::group(['prefix' => 'category', 'middleware' => ['permission:department_of_departments']], function () {
        Route::get('/all', 'web\CategoryController@index')->name('category.view');
        Route::view('/add', 'Admin.Category.add')->name('category.add');
        Route::post('insert', 'web\CategoryController@insert')->name('category.insert');
        Route::get('/edit/{id}', 'web\CategoryController@show')->name('category.edit');
        Route::post('update/{id}', 'web\CategoryController@update')->name('category.update');
        Route::post('delete', 'web\CategoryController@delete')->name('category.delete');
        Route::post('sorted', 'web\CategoryController@Sorted')->name('category.sorted');
        Route::get('/delivery/{location_id}', 'web\CategoryController@ViewSortedDelivery')->name('category.delivery');
        Route::post('sorted/delivery', 'web\CategoryController@SortedDelivery')->name('category.sorted.delivery');
        Route::post('activation', 'web\CategoryController@activation')->name('category.activation');
        Route::get('items/{id}', 'web\CategoryController@items')->name('category.items');;
        Route::post('sorted/market', 'web\CategoryController@sortedMarket')->name('category.sorted.market');;

    });

    Route::group(['prefix' => 'sub/category', 'middleware' => ['permission:sub_departments_management']], function () {
        Route::get('/get/{id}', 'web\SubCategoryController@index')->name('sub.category.view');
        Route::get('/add/category/{id}', 'web\SubCategoryController@AddPage')->name('sub.category.add');
        //Route::view('/add','Admin.SubCategory.add')->name('sub.category.add');
        Route::post('insert/category/{id}', 'web\SubCategoryController@insert')->name('sub.category.insert');
        Route::get('/edit/{id}', 'web\SubCategoryController@show')->name('sub.category.edit');
        Route::post('update/{id}/category/{category_id}', 'web\SubCategoryController@update')->name('sub.category.update');
        Route::post('delete', 'web\SubCategoryController@delete')->name('sub.category.delete');

        Route::post('sorted', 'web\SubCategoryController@Sorted')->name('sub.category.sorted');
        Route::post('activation', 'web\SubCategoryController@activation')->name('sub.category.activation');
        Route::get('items/{id}', 'web\SubCategoryController@items')->name('sub.category.items');;
        Route::get('sorted', 'web\SubCategoryController@sorted')->name('sub.category.sorted');
        Route::post('sorted/market', 'web\SubCategoryController@SortedMarket')->name('sub.category.sorted.market');

    });

    Route::group(['prefix' => 'brands'], function () {
        Route::get('/all', 'web\BrandsController@index')->name('brands.view');
        Route::get('/add', 'web\BrandsController@AddPage')->name('brands.add');
        //Route::view('/add','Admin.SubCategory.add')->name('sub.category.add');
        Route::post('insert', 'web\BrandsController@insert')->name('brands.insert');
        Route::get('/edit/{id}', 'web\BrandsController@show')->name('brands.edit');
        Route::post('update/{id}', 'web\BrandsController@update')->name('brands.update');
        Route::post('delete', 'web\BrandsController@delete')->name('brands.delete');

        Route::post('sorted', 'web\BrandsController@Sorted')->name('brands.sorted');
        Route::post('activation', 'web\BrandsController@activation')->name('brands.activation');

    });
    Route::group(['prefix' => 'country'], function () {
        Route::get('/all', 'web\CountryController@index')->name('country.view');
        Route::get('/add', 'web\CountryController@AddPage')->name('country.add');
        //Route::view('/add','Admin.SubCategory.add')->name('sub.category.add');
        Route::post('insert', 'web\CountryController@insert')->name('country.insert');
        Route::get('/edit/{id}', 'web\CountryController@show')->name('country.edit');
        Route::post('update/{id}', 'web\CountryController@update')->name('country.update');
        Route::post('delete', 'web\CountryController@delete')->name('country.delete');

//        Route::post('sorted', 'web\BrandsController@Sorted')->name('brands.sorted');
//        Route::post('activation', 'web\BrandsController@activation')->name('brands.activation');

    });

    Route::group(['prefix' => 'units'], function () {
        Route::get('/all', 'web\UnitsController@index')->name('units.view');

        Route::view('/add', 'Admin.Units.add')->name('units.add');
        Route::post('insert', 'web\UnitsController@insert')->name('units.insert');

        Route::get('/edit/{id}', 'web\UnitsController@show')->name('units.edit');
        Route::post('update/{id}', 'web\UnitsController@update')->name('units.update');

        Route::post('activation', 'web\UnitsController@activation')->name('units.activation');
        Route::post('delete', 'web\UnitsController@delete')->name('units.delete');
        Route::post('activation/all', 'web\UnitsController@activation_all')->name('units.activation.all');
        Route::post('delete/all', 'web\UnitsController@delete_all')->name('units.delete.all');
    });

    Route::group(['prefix' => 'features'], function () {
        Route::get('/all', 'web\FeaturesController@index')->name('features.view');

        Route::view('/add', 'Admin.Features.add')->name('features.add');
        Route::post('insert', 'web\FeaturesController@insert')->name('features.insert');

        Route::get('/edit/{id}', 'web\FeaturesController@show')->name('features.edit');
        Route::post('update/{id}', 'web\FeaturesController@update')->name('features.update');

        Route::post('activation', 'web\FeaturesController@activation')->name('features.activation');
        Route::post('delete', 'web\FeaturesController@delete')->name('features.delete');
        Route::post('activation/all', 'web\FeaturesController@activation_all')->name('features.activation.all');
        Route::post('delete/all', 'web\FeaturesController@delete_all')->name('features.delete.all');
    });


    Route::group(['prefix' => 'sliders', 'middleware' => ['permission:slider_image_management']], function () {
        Route::get('/all', 'web\SlidersController@index')->name('sliders.view');

        Route::view('/add', 'Admin.Sliders.add')->name('sliders.add');
        Route::post('insert', 'web\SlidersController@insert')->name('sliders.insert');

        Route::get('/edit/{id}', 'web\SlidersController@show')->name('sliders.edit');
        Route::post('update/{id}', 'web\SlidersController@update')->name('sliders.update');

        Route::post('activation', 'web\SlidersController@activation')->name('sliders.activation');
        Route::post('delete', 'web\SlidersController@delete')->name('sliders.delete');
        Route::post('activation/all', 'web\SlidersController@activation_all')->name('sliders.activation.all');
        Route::post('delete/all', 'web\SlidersController@delete_all')->name('sliders.delete.all');
    });

    Route::group(['prefix' => 'slidersOffer', 'middleware' => ['permission:slider_management_offers']], function () {
        Route::get('/all', 'web\SlidersOfferController@index')->name('slidersOffer.view');

//        Route::view('/add','Admin.SlidersOffer.add')->name('slidersOffer.add');
        Route::get('/add', 'web\SlidersOfferController@add')->name('slidersOffer.add');
        Route::post('insert', 'web\SlidersOfferController@insert')->name('slidersOffer.insert');

        Route::get('/edit/{id}', 'web\SlidersOfferController@show')->name('slidersOffer.edit');
        Route::post('update/{id}', 'web\SlidersOfferController@update')->name('slidersOffer.update');

        Route::post('activation', 'web\SlidersOfferController@activation')->name('slidersOffer.activation');
        Route::post('delete', 'web\SlidersOfferController@delete')->name('slidersOffer.delete');
        Route::post('activation/all', 'web\SlidersOfferController@activation_all')->name('slidersOffer.activation.all');
        Route::post('delete/all', 'web\SlidersOfferController@delete_all')->name('slidersOffer.delete.all');
    });
    Route::group(['prefix' => 'stors'], function () {

        Route::get('/show/export/pdf', 'web\StorsController@ShowExportPdf')->name('stors.show.export.pdf');
        Route::get('/export/pdf/{location_id}/{category_id}', 'web\StorsController@ExportPdf')->name('stors.export.pdf');


        Route::group(['middleware' => ['permission:stores_show']], function () {
            Route::get('/all', 'web\StorsController@index')->name('stors.view');
            Route::get('/items3', 'web\StorsController@items')->name('stors.items');
            Route::get('/show/{location_id}', 'web\StorsController@show')->name('stors.show');
            Route::get('/items/transaction/{location_id}/{item_id}', 'web\StorsController@transactionShow')->name('stors.transaction');
            Route::get('/items/transaction', 'web\StorsController@transaction')->name('stors.transaction.show');
        });
        Route::group(['middleware' => ['permission:stores_add_transaction']], function () {
            Route::post('/items/transaction/add', 'web\StorsController@addTransaction')->name('stors.transaction.add');
            Route::post('/items/transaction/delete', 'web\StorsController@deleteTransaction')->name('stors.transaction.delete');
            Route::post('/items/transaction/deleteAll', 'web\StorsController@deleteItemTransaction')->name('stors.transaction.deleteAll');
        });

        Route::post('/items/transaction/liveUpdate', 'web\StorsController@Live')->name('stors.transaction.liveUpdate');


    });


    Route::group(['prefix' => 'items'], function () {
        Route::group(['middleware' => ['permission:items_show']], function () {
            Route::get('/all', 'web\ItemsController@index')->name('items.view');
            Route::get('/ajax/all/{category?}', 'web\ItemsController@getAllDataAjax')->name('items.ajax.data');
            Route::get('/not/active/all', 'web\ItemsController@NotActive')->name('not.active.items.view');
            Route::get('/market/{id}', 'web\ItemsController@market')->name('items.market');
            Route::get('/add', 'web\ItemsController@show_add_page')->name('items.add');;

            Route::post('insert', 'web\ItemsController@insert')->name('items.insert');;

        });

        Route::group(['middleware' => ['permission:items_add_edit']], function () {
            Route::get('/edit/{id}', 'web\ItemsController@show')->name('items.edit');
            Route::post('update/{id}', 'web\ItemsController@update')->name('items.update');
            Route::post('live/update', 'web\ItemsController@Live')->name('items.liveUpdate');
            Route::post('order/addItem', 'web\ItemsController@addItem');
            Route::post('sorted', 'web\ItemsController@Sorted')->name('items.sorted');
            Route::post('sortedOffer', 'web\ItemsController@sortedOffer')->name('items.sortedOffer');
            Route::post('market/sorted', 'web\ItemsController@SortedMarket')->name('items.market.sorted');
            Route::post('activation', 'web\ItemsController@activation')->name('items.activation')->middleware('permission:items_active_edit');
            Route::post('activation/all', 'web\ItemsController@activation_all')->name('items.activation.all');

        });

        Route::group(['middleware' => ['permission:items_add_delete']], function () {
            Route::post('delete', 'web\ItemsController@delete')->name('items.delete');
            Route::post('delete/all', 'web\ItemsController@delete_all')->name('items.delete.all');
            Route::post('deleteFromOffer', 'web\ItemsController@deleteFromOffer')->name('items.deleteFromOffer');

        });

        Route::get('getToSelect', 'web\ItemsController@getToSelect');
        Route::post('item/get/sub/category', 'web\ItemsController@GetSubCategory')->name('items.sub.category');
    });


    Route::group(['prefix' => 'time/working', 'middleware' => ['permission:delivery_time_management']], function () {
        Route::get('/all', 'web\TimeWorkingController@index')->name('time_working.view');
        Route::get('/timeWorkingDailyView/{id?}', 'web\TimeWorkingController@timeWorkingDailyView')->name('timeWorkingDailyView');
        Route::post('/timeWorkingDailyUpdate/{id}', 'web\TimeWorkingController@timeWorkingDailyUpdate')->name('timeWorkingDailyUpdate');

        Route::view('/add', 'Admin.TimeWorking.add')->name('time_working.add');
        Route::post('insert', 'web\TimeWorkingController@insert')->name('time_working.insert');

        Route::get('/edit/{id}', 'web\TimeWorkingController@show')->name('time_working.edit');
        Route::post('update/{id}', 'web\TimeWorkingController@update')->name('time_working.update');

        Route::post('activation', 'web\TimeWorkingController@activation')->name('time_working.activation');
        Route::post('activationDaily', 'web\TimeWorkingController@activationDaily')->name('time_working_Daily.activation');
        Route::post('updateType', 'web\TimeWorkingController@updateType')->name('time_working_Daily.updateType');
        Route::post('delete', 'web\TimeWorkingController@delete')->name('time_working.delete');
        Route::post('activation/all', 'web\TimeWorkingController@activation_all')->name('time_working.activation.all');
        Route::post('delete/all', 'web\TimeWorkingController@delete_all')->name('time_working.delete.all');
        Route::post('sorted', 'web\TimeWorkingController@Sorted')->name('time_working.sorted');
    });


    Route::group(['prefix' => 'customer'], function () {
        Route::get('/all', 'web\CustomerController@index')->name('customer.view')->middleware('permission:custumer_show');
        Route::get('/all2', 'web\CustomerController@all2')->middleware('permission:custumer_show');
        Route::view('/add', 'Admin.Customer.add')->name('customer.add')->middleware('permission:custumer_operation');
        Route::post('insert', 'web\CustomerController@insert')->name('customer.insert')->middleware('permission:custumer_operation');

        Route::get('/edit/{id}', 'web\CustomerController@show')->name('customer.edit')->middleware('permission:custumer_operation');
        Route::post('update', 'web\CustomerController@update')->name('customer.update')->middleware('permission:custumer_operation');
        Route::post('update/{id}', 'web\CustomerController@updateName')->name('customer.update.name')->middleware('permission:custumer_operation');

        Route::post('activation', 'web\CustomerController@activation')->name('customer.activation')->middleware('permission:custumer_operation');
        Route::post('delete', 'web\CustomerController@delete')->name('customer.delete')->middleware('permission:custumer_operation');
        Route::post('activation/all', 'web\CustomerController@activation_all')->name('customer.activation.all')->middleware('permission:custumer_operation');
        Route::post('delete/all', 'web\CustomerController@delete_all')->name('customer.delete.all')->middleware('permission:custumer_operation');
    });


    Route::group(['prefix' => 'orders'], function () {


        Route::get('/daily/view/map', 'web\OrdersController@OrdersDailyMap')->name('orders.daily.view.map');
        Route::post('/info/map', 'web\OrdersController@InfoMap')->name('orders.info.map');


        Route::get('getAllData', 'web\OrdersController@getAllData')->name('orders.getAllData');


        Route::get('/all', 'web\OrdersController@index')->name('orders.view');
        Route::get('/ordersDaily', 'web\OrdersController@ordersDaily')->name('orders.ordersDaily');
        Route::get('/getAll/{active?}', 'web\OrdersController@getAll');
        Route::get('/items/{id}', 'web\OrdersController@showItems')->name('orders.show.items');
        Route::get('/itemsSale/{id}', 'web\OrdersController@itemsSale')->name('orders.show.itemsSale');
        Route::get('/checkQuantity', 'web\OrdersController@checkQuantity')->name('orders.show.checkQuantity');
        Route::get('/export/pdf/items/{id}', 'web\OrdersController@ExportPDF')->name('orders.export.pdf.items');
        Route::post('delete', 'web\OrdersController@delete')->name('orders.delete');
        Route::post('deleteItem', 'web\OrdersController@deleteItem')->name('orders.deleteItem');
        Route::post('updateItem', 'web\OrdersController@updateItem')->name('orders.updateItem');
        Route::post('updateDeliveryStatus', 'web\OrdersController@updateDeliveryStatus')->name('orders.updateDeliveryStatus');
        Route::get('ordersDailyNarby', 'web\OrdersController@ordersDailyNarby')->name('orders.ordersDailyNarby');
        Route::get('getAllDataDaily', 'web\OrdersController@getAllDataDaily')->name('orders.getAllDataDaily');
        Route::get('ordersTomorrow', 'web\OrdersController@ordersTomorrow')->name('orders.ordersTomorrow');
        Route::get('getAllDataTomorrow', 'web\OrdersController@getAllDataTomorrow')->name('orders.getAllDataTomorrow');
        Route::post('live/update', 'web\OrdersController@Live')->name('orders.liveUpdate');

        Route::post('change/date', 'web\OrdersController@ChangeOrderDate')->name('orders.change.date');
        Route::post('change/time', 'web\OrdersController@ChangeOrderTime')->name('orders.change.time');
        Route::post('change/location', 'web\OrdersController@ChangeOrderLocation')->name('orders.change.location');
        Route::post('change/delivery/price/{id}', 'web\OrdersController@ChangeOrderDeliveryPrice')->name('orders.change.delivery_price');


        Route::get('ordersTomorrowNew', 'web\OrdersController@ordersTomorrow_new')->name('orders.ordersTomorrow_new');
        Route::get('getAllDataTom', 'web\OrdersController@getAllDataTom')->name('orders.getAllDataTom');

    });

    Route::group(['prefix' => 'sales'], function () {
        Route::post('/all', 'web\SalesController@all')->name('sales.all');
        Route::get('/index', 'web\SalesController@index')->name('sales.view');
        Route::get('/orderItem/{id}', 'web\SalesController@orderItem');
        Route::get('/allOrderItem/{id}', 'web\SalesController@allOrderItem');


    });


    Route::group(['prefix' => 'contacts'], function () {
        Route::get('/all', 'web\ContactsController@index')->name('contacts.view')->middleware('permission:customer_message_management');
        Route::post('/new', 'web\ContactsController@newMessage')->name('contacts.new');
        Route::post('delete', 'web\ContactsController@delete')->name('contacts.delete');
        Route::get('messages/show/{id}', 'web\ContactsController@showMessageFromCustomer')->name('contacts.show.message');
    });


//    ->middleware('permission:edit_role')

    Route::group(['prefix' => 'roles', 'namespace' => 'web', 'as' => 'roles.', 'middleware' => ['permission:role_show']], function () {
        Route::get('/', 'RoleController@index')->name('all.index');
        Route::get('create', 'RoleController@create')->name('create.index');
        Route::post('store', 'RoleController@store')->name('create.store');
        Route::get('edit/{id}', 'RoleController@edit')->name('edit.index');
        Route::get('getAll', 'RoleController@getDataTable')->name('all.data');
        Route::post('delete', 'RoleController@delete')->name('delete');
    });


    Route::group(['prefix' => 'apps'], function () {
        Route::get('/all', 'web\AppsModelController@index')->name('apps.view');
        Route::get('/add', 'web\AppsModelController@AddPage')->name('apps.add');
        //Route::view('/add','Admin.SubCategory.add')->name('sub.category.add');
        Route::post('insert', 'web\AppsModelController@insert')->name('apps.insert');
        Route::get('/edit/{id}', 'web\AppsModelController@show')->name('apps.edit');
        Route::post('update/{id}', 'web\AppsModelController@update')->name('apps.update');
        Route::post('delete', 'web\AppsModelController@delete')->name('apps.delete');

        Route::post('sorted', 'web\AppsModelController@Sorted')->name('apps.sorted');
        Route::post('activation', 'web\AppsModelController@activation')->name('apps.activation');


        Route::group(['prefix' => 'slider'], function () {
            Route::get('/show/{id}', 'web\AppsSliderController@index')->name('slider.apps.view');
            Route::get('/add/{id}', 'web\AppsSliderController@add')->name('slider.apps.add');
            //Route::view('/add','Admin.SubCategory.add')->name('sub.category.add');
            Route::post('insert/{id}', 'web\AppsSliderController@insert')->name('slider.apps.insert');
            Route::get('/edit/{id}', 'web\AppsSliderController@show')->name('slider.apps.edit');
            Route::post('update/{id}', 'web\AppsSliderController@update')->name('slider.apps.update');
            Route::post('delete', 'web\AppsSliderController@delete')->name('slider.apps.delete');

            Route::post('sorted', 'web\AppsSliderController@Sorted')->name('slider.apps.sorted');
            Route::post('activation', 'web\AppsSliderController@activation')->name('slider.apps.activation');

        });

    });


});

/*Route::group(['prefix' => 'products'], function () {
        Route::get('/all' , 'web\ProductsController@index')->name('products.view');

        Route::get('/add' , 'web\ProductsController@show_add_page')->name('products.add');
        Route::post('insert', 'web\ProductsController@insert')->name('products.insert');

        Route::get('/edit/{id}' , 'web\ProductsController@show')->name('products.edit');
        Route::post('update/{id}', 'web\ProductsController@update')->name('products.update');

        Route::post('activation', 'web\ProductsController@activation')->name('products.activation');
        Route::post('activation/all', 'web\ProductsController@activation_all')->name('products.activation.all');

        Route::post('delete', 'web\ProductsController@delete')->name('products.delete');
        Route::post('delete/all', 'web\ProductsController@delete_all')->name('products.delete.all');

        Route::post('filter/item', 'web\ProductsController@getItem')->name('products.getItem');
    });*/
Route::prefix('/image')->group(function () {

    Route::get('/{size}/{id}', ['as' => 'image', 'uses' => 'image\ImageHandler@getPublicImage']);
    Route::get('/{id}', ['as' => 'image', 'uses' => 'image\ImageHandler@getDefaultImage']);
});
Route::prefix('/file')->group(function () {
    Route::get('/{id}', ['as' => 'image', 'uses' => 'image\FileHandler@download']);
});
Route::prefix('/imageItem')->group(function () {

    Route::get('/{size}/{id}', ['as' => 'image', 'uses' => 'image\ImageHandler@getItemImage']);

});
Route::group(['prefix' => 'delivery'], function () {

    Route::post('new/insert', 'web\DeliveryController@Newinsert')->name('new.delivery.insert');
    Route::post('new/update/{id}', 'web\DeliveryController@Newupdate')->name('new.delivery.update');

    Route::get('/map', 'web\DeliveryController@map')->name('delivery.map')->middleware('permission:delivery_management');

    Route::get('/all', 'web\DeliveryController@index')->name('delivery.view')->middleware('permission:delivery_management');
    Route::get('/all2', 'web\DeliveryController@all2');
    Route::get('/add', 'web\DeliveryController@add')->name('delivery.add');

    Route::post('insert', 'web\DeliveryController@insert')->name('delivery.insert');

    Route::get('/edit/{id}', 'web\DeliveryController@show')->name('delivery.edit');
    Route::post('update', 'web\DeliveryController@update')->name('delivery.update');
    Route::post('update/{id}', 'web\DeliveryController@updateName')->name('delivery.update.name');

    Route::post('activation', 'web\DeliveryController@activation')->name('delivery.activation');
    Route::post('delete', 'web\DeliveryController@delete')->name('delivery.delete');
    Route::post('activation/all', 'web\DeliveryController@activation_all')->name('delivery.activation.all');
    Route::post('delete/all', 'web\DeliveryController@delete_all')->name('delivery.delete.all');
    Route::get('updateCustomerLocationIndex', 'web\DeliveryController@updateLocationView')->name('updateCustomerLocationIndex')->middleware('permission:address_change_requests');
    Route::get('updateCustomerLocationData', 'web\DeliveryController@updateCustomerLocationData')->name('updateCustomerLocationData');
    Route::post('updateLocation', 'web\DeliveryController@updateLocation')->name('delivery.updateLocation');
    Route::post('live/update', 'web\DeliveryController@liveUpdate')->name('delivery.liveUpdate');

});


Route::group(['prefix' => 'users'], function () {
    Route::get('/all', 'web\UsersController@index')->name('users.view')->middleware('permission:custumer_show');
    Route::get('/all2', 'web\UsersController@all2')->middleware('permission:custumer_show');
    Route::get('/add', 'web\UsersController@add')->name('users.add')->middleware('permission:custumer_operation');
    Route::post('insert', 'web\UsersController@Newinsert')->name('users.insert')->middleware('permission:custumer_operation');

    Route::get('/edit/{id}', 'web\UsersController@show')->name('users.edit')->middleware('permission:custumer_operation');
    Route::post('update/{id}', 'web\UsersController@Newupdate')->name('users.update')->middleware('permission:custumer_operation');

    Route::post('activation', 'web\UsersController@activation')->name('users.activation')->middleware('permission:custumer_operation');
    Route::post('delete', 'web\UsersController@delete')->name('users.delete')->middleware('permission:custumer_operation');
    Route::post('activation/all', 'web\UsersController@activation_all')->name('users.activation.all')->middleware('permission:custumer_operation');
    Route::post('delete/all', 'web\UsersController@delete_all')->name('users.delete.all')->middleware('permission:custumer_operation');

    Route::post('change/country', 'web\UsersController@changeCountry')->name('users.change.country')->middleware('permission:custumer_operation');
});



