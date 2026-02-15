<?php


namespace AuditorErp\Traits;


trait Base
{
  /**
   * get the config of package
   * @param $key
   * @param null $default
   * @return \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
   * @author
   */
  function config($key, $default = null)
  {



    return config("Setting.$key", $default);
  }
}
