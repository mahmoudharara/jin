<?php

namespace AuditorErp;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

class AuditorErpServiceProvider extends ServiceProvider
{

  /**
   * The controller namespace for the application.
   *
   * @var string|null
   */
  protected $namespace = 'AuditorErp\Http\Controllers';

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
    parent::boot();
    // register configs @author
    $this->publishes([
      __DIR__ . '/../config/Setting.php' => config_path('Setting.php'),
    ]);
    // register migrations @author
//    $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
//    $this->map();
  }


  /**
   * register package's helpers
   * @author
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
    Route::prefix('api/v1/erp')
      ->middleware('api')
      ->namespace($this->namespace)
      ->group(base_path('Packages/AuditorErp/routes/api.php'));
  }
}
