<?php

namespace App\Providers;

use App\Locations;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use App\Orders;
use Maatwebsite\Excel\Sheet;
use App\Contacts;
use App\Country;

use Illuminate\Support\Facades\Auth;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */


    public function boot()
    {





            view()->composer('panel.*', function ($view) {
                if (\auth()->check()) {
                    $user = \auth()->user();
                    $locations = \auth()->user()->locations;

                    $currant_locations = Locations::query();
                    if ($locations == 1) {
                        $currant_locations = $currant_locations->where('country_id', $user->current_country)->get();
                    } else {
                        $currant_locations = $currant_locations->where('id', json_decode($locations))->get();
                    }
                    $view->with('current_user',$user);
                    $view->with('currant_locations', $currant_locations);
                }

            });



    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
//        $this->app->bind('App\Repositories\Category\ICategoryRepository' ,'App\Repositories\Category\CategoryRepository' );
//        $this->app->bind('App\Repositories\Units\IUnitsRepository' ,'App\Repositories\Units\UnitsRepository' );
//        $this->app->bind('App\Repositories\Features\IFeaturesRepository' ,'App\Repositories\Features\FeaturesRepository' );
//        $this->app->bind('App\Repositories\Items\IItemsRepository' ,'App\Repositories\Items\ItemsRepository' );
//        $this->app->bind('App\Repositories\Products\IProductsRepository' ,'App\Repositories\Products\ProductsRepository' );
//        $this->app->bind('App\Repositories\Sliders\ISlidersRepository' ,'App\Repositories\Sliders\SlidersRepository' );
//        $this->app->bind('App\Repositories\Customer\ICustomerRepository' ,'App\Repositories\Customer\CustomerRepository' );
//        $this->app->bind('App\Repositories\TimeWorking\ITimeWorkingRepository' ,'App\Repositories\TimeWorking\TimeWorkingRepository' );
//        $this->app->bind('App\Repositories\Orders\IOrdersRepository' ,'App\Repositories\Orders\OrdersRepository' );
//        $this->app->bind('App\Repositories\Contacts\IContactsRepository' ,'App\Repositories\Contacts\ContactsRepository' );
//        $this->app->bind('App\Repositories\Promo\IPromoRepository' ,'App\Repositories\Promo\PromoRepository' );

    }
}
