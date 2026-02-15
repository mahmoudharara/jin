<?php


namespace Firebase\FCM\Traits;


trait Base
{
  /**
   * get the config of package
   * @param $key
   * @param null $default
   * @return \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
   * @author Amr
   */
  function config($key, $default = null)
  {
    return config("firebase.$key", $default);
  }
}
