<?php


namespace AuditorErp\Traits;


trait Client
{
  private $_client = null;

  /**
   * initialize the google client
   * @author
   */
  function initClient()
  {
    if (!$this->_client)
      $this->_client = new \GuzzleHttp\Client();
    return $this;
  }

  /**
   * @return null
   * @author
   */
  public function getClient()
  {
    $this->initClient();
    return $this->_client;
  }

}
