<?php


namespace Firebase\FCM\Traits;


trait Project
{
  /**
   * get the scope of FCM service
   * @return \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
   * @author Amr
   */
  function getScope()
  {
    return $this->config('FCM.scope');
  }

  /**
   * get the json authentication file
   * @return \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
   * @author Amr
   */
  function getAuthenticationKey()
  {

    return $this->config('auth.key');
  }

  /** get the project's id
   * @return \Illuminate\Config\Repository|\Illuminate\Contracts\Foundation\Application|mixed
   * @author Amr
   */
  function getProjectId()
  {
    return $this->config('project_name');
  }

  /**
   * get the service of fcm
   * @return mixed
   * @author Amr
   */
  function service()
  {
    return collect($this->config('FCM.service'));
  }

  /**
   * prepare the response
   * @param $response
   * @return mixed
   * @author Amr
   */
  function getResponse($response)
  {
    return json_decode($response->getBody(), true);
  }


  function responseHandler($response)
  {
    return $this;
  }

}
