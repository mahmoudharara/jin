<?php


namespace Firebase\FCM\Facades;


use Illuminate\Support\Facades\Facade;

class FCM extends Facade
{
  /**
   * Get the registered name of the component.
   *
   * @return string
   */
  protected static function getFacadeAccessor()
  {
    return \Firebase\FCM\FCM::class;
  }
}
