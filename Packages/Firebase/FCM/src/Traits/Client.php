<?php


namespace Firebase\FCM\Traits;


trait Client
{

  private $_client = null;

  /**
   * initialize the google client
   * @author Amr
   */
  function initClient()
  {
    if (!$this->_client)
      $this->_client = new \Google_Client();
    return $this;
  }

  /**
   * @return null
   * @author Amr
   */
  public function getClient()
  {
    return $this->_client;
  }

  /** get the authorized client
   * ready for requests
   * @return mixed
   * @author Amr
   */
  function getAuthorizedClient()
  {
    $this->initClient();
    // Authentication with the GOOGLE_APPLICATION_CREDENTIALS environment variable
    $this->_client->useApplicationDefaultCredentials();

    // Alternatively, provide the JSON authentication file directly.
    $this->_client->setAuthConfig($this->getAuthenticationKey());

    // Add the scope as a string (multiple scopes can be provided as an array)
    $this->_client->addScope($this->getScope());

    // Returns an instance of GuzzleHttp\Client that authenticates with the Google API.
    return $this->_client->authorize();
  }
}
