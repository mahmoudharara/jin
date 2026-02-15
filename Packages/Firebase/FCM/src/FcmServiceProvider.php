<?php

namespace Firebase\FCM;

use Illuminate\Support\Facades\File;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Modules\Cashier\Http\Middleware\LanguageMiddleware;

class FcmServiceProvider extends ServiceProvider
{

  public $helpers = [
    'helpers'
  ];

  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    $this->registerHelpers();
  }

  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    // register configs @author Amr
    $this->publishes([
      __DIR__ . '/../config/firebase.php' => config_path('firebase.php'),
    ]);
    // register migrations @author Amr
    $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
  }


  /**
   * register package's helpers
   * @author Amr
   */
  function registerHelpers()
  {
    foreach ($this->helpers as $helper) {
      $helper_path = __DIR__ . '/Helpers/' . $helper . '.php';
      if (File::isFile($helper_path)) {
        require_once $helper_path;
      }
    }
  }

  /**
   * Define the routes for the application.
   *
   * @return void
   */
  public function map()
  {
    $this->mapApiRoutes();
  }

  /**
   * Define the "api" routes for the application.
   *
   * These routes are typically stateless.
   *
   * @return void
   */
  protected function mapApiRoutes()
  {
    Route::prefix('api/v1')
      ->middleware('api')
      ->group(base_path('Packages/Firebase/FCM/route/api.php'));
  }
}
