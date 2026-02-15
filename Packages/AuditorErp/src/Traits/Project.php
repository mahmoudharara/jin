<?php


namespace AuditorErp\Traits;


trait Project
{
  /**
   * api key
   * @return mixed
   * @author
   */
  function getUers()
  {
    return $this->config('auth.user');
  }

  /**
   * static title
   * @return mixed
   * @author
   */
  function getTitle()
  {
    return $this->config('body.title');
  }

  /**
   * static response's type
   * @return mixed
   * @author
   */
  function getResponseType()
  {
    return $this->config('body.response_type');
  }

  /**
   * @static body's params that are binded in each request
   * @return array
   * @author
   */
  function staticBodyParams()
  {
    return [];
  }

}
