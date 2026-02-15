<?php
if (!function_exists('send_notification_for_customers')) {
  /**
   * send notification for customers or a single one
   * @param $data
   * @param null $models
   * @author Amr
   */
  function send_notification_for_customers($data,$code=null, $models = null)
  {

    $data['sound'] = false;
    send_notification_for_models($data , \App\Customer::class,$code.'-'.'customers' , $models);
  }
}
if (!function_exists('send_notification_for_deliveries')) {
    /**
     * send notification for customers or a single one
     * @param $data
     * @param null $models
     * @author Amr
     */
    function send_notification_for_deliveries($data, $models = null)
    {

        send_notification_for_models($data , \App\DeliveryTeam::class,'deliveries' , $models);
    }
}
