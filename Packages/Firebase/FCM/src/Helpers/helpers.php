<?php

if (!function_exists('send_notification')) {
  /**
   * send notifications for all types
   * @param $data
   * @param $destinationMethod
   * @param $destinationValue
   * @param null $handler
   * @author Amr
   */
  function send_notification($data, $destinationMethod, $destinationValue, $handler = null)
  {

    $methodName = "set" . ucfirst($destinationMethod);

    \Firebase\FCM\Facades\FCM::setData($data)
      ->{$methodName}($destinationValue)
      ->send(function ($response, $_self) use ($handler) {
        if ($handler) {
          return $handler($response, $_self);
        }
      });
  }
}
