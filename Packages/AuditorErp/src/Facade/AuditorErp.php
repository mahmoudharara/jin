<?php


namespace AuditorErp\Facade;


use Illuminate\Support\Facades\Facade;

class AuditorErp extends Facade
{
  /**
   * Get the registered name of the component.
   *
   * @return string
   */
  protected static function getFacadeAccessor()
  {
    return \AuditorErp\AuditorErp::class;
  }
}
