<?php


namespace AuditorErp\Traits\Request;


trait Sending
{

    /**
     * the sending url
     * @return mixed
     * @author
     */
    private function getBaseSendingUrl()
    {

//        return $this->config('services.sending.url');
        return "http://meratmanzelapi.auditorerp.cloud/";
    }




  /**
   * send sms message then publish the response's attributes
   * @author
   */
  function send()
  {

    $response = $this->getClient()->request($this->getSendingMethod(), $this->getUrlReference(), ['json' => $this->getBody()]);

    $this->setResponseStatusCode($response->getStatusCode());
    $this->setResponse($response->getBody()->getContents());

    return $this;
  }

}
