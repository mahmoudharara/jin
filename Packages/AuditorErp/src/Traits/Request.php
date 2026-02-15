<?php


namespace AuditorErp\Traits;


use Illuminate\Support\Arr;
use AuditorErp\Exceptions\RequestFailedException;
use AuditorErp\Traits\Request\Sending;

trait Request
{
    use Sending;

    private $__body = [];
    private $__response = null;
    private $__reference = null;
    private $__sendingMethod = null;
    private $__dataType = null;
    private $__responseStatusCode = null;

    public function __construct()
    {
        $this->initializeRequestBody();
    }

    /**
     * @return null
     */
    public function getResponseStatusCode()
    {
        return $this->__responseStatusCode;
    }

    /**
     * @param null $_responseStatusCode
     */
    public function setResponseStatusCode($_responseStatusCode): void
    {
        $this->__responseStatusCode = $_responseStatusCode;
    }

    /**
     * set api's response
     * @param $response
     * @return $this
     * @author
     */
    public function setResponse($response)
    {
        $this->__response = json_decode($response, true);
        return $this;
    }

    /**
     * get api's response
     * @return null
     * @author
     */
    public function getResponse()
    {
        return $this->__response;
    }

    /**
     * @return array
     */
    public function getBody(): array
    {
        return $this->__body;
    }

    /**
     * @param array $_body
     * @return $this
     */
    public function setBody(array $_body)
    {
        $this->__body = array_merge($this->__body, $_body);
        return $this;
    }

    /**
     * @param $reference
     * @return $this
     */
    public function setUrlReference($reference)
    {
        $this->__reference = $reference ? $this->getBaseSendingUrl() . $reference : $this->getBaseSendingUrl();
        return $this;
    }

    /**
     * @param $reference
     * @return $this
     */
    public function getUrlReference()
    {
        return $this->__reference;
    }



    /**
     * @return null
     */
    public function getDataType()
    {
        if ($this->getSendingMethod() == 'post'  || $this->getSendingMethod() == 'POST')
            return  'json' ;

        return 'query';
    }


    /**
     * @param $sending_method
     * @return $this
     */
    public function setSendingMethod($sending_method = 'post')
    {
        $this->__sendingMethod = $sending_method;
        return $this;
    }

    /**
     * @param $sending_method
     * @return $this
     */
    public function getSendingMethod()
    {
        return $this->__sendingMethod;
    }

    /**
     * prepare the request's body
     * @author
     */
    public function initializeRequestBody()
    {
        $this->__body = array_merge($this->__body, $this->staticBodyParams());
    }

    /**
     * Developer can call this method once request is
     * finished successfully
     * @param $callback
     * @return $this
     * @author
     */
    function onSuccess($callback)
    {

        if ($this->getResponseStatusCode() >= 200 && $this->getResponseStatusCode() < 300)
            $callback($this->getResponse(), $this->getBody());
        return $this;
    }

    /**
     * Developer can use this function if the request failed
     * @param $callback
     * @return $this
     * @author
     */
    function onFailed($callback)
    {
        $callback($this->getResponse(), $this->getBody());
        return $this;
    }

    /**
     * Developer can call this function to handle the response
     * whether succeeded or failed
     * @param $callback
     * @return $this
     */
    function responseListener($callback)
    {
        $callback($this->getResponse(), $this->getBody());
        return $this;
    }
}
