<?php


namespace Firebase\FCM\Traits;


trait Request
{

  private $_data = [];
  private $_topic = null;
  private $_token = null;
  private $_condition;

  /**
   * @return array
   * @author Amr
   */
  public function getData(): array
  {
    $_data = collect($this->_data);

    $_staticData = collect( $this->config('FCM.payload.data',[]));
    if($_data->has('sound') && $_data->get('sound') == false){
      $_staticData = $_staticData->except('sound');
      $_data = $_data->except('sound');
    }
       return array_merge($_data->toArray() ,$_staticData->toArray());
  }

  /**
   * @param array $data
   * @return $this
   * @author Amr
   */
  public function setData(array $data): self
  {
    $this->_data = $data;
    return $this;
  }

  function getNotification(){
    return collect($this->getData())->only(['title' , 'body' , 'image','position','item_id','category_id','steering_type','url'])->merge($this->config('FCM.payload.notification',[]));
  }
  /**
   * @return null
   */
  public function getTopic()
  {
    return $this->_topic;
  }

  /**
   * @param null $topic
   * @return $this
   * @author Amr
   */
  public function setTopic($topic): self
  {
    $this->_topic = $topic;
    return $this;
  }

  /**
   * @return null
   */
  public function getToken()
  {
    return $this->_token;
  }

  /**
   * @param null $token
   * @return $this
   * @author Amr
   */
  public function setToken($token): self
  {
    $this->_token = $token;
    return $this;
  }

  /**
   * @return mixed
   */
  public function getCondition()
  {
    return $this->_condition;
  }

  /**
   * @param mixed $condition
   * @return $this
   * @author Amr
   */
  public function setCondition($condition): self
  {
    $this->_condition = $condition;
    return $this;
  }

  /**
   * get android's message
   * @return array[]
   * @author Amr
   */
  function getAndroid()
  {
    return [
      'android' => [
//        'notification' => $this->getNotification(),
        'data' =>$this->getData()//$this->getData()
      ]
    ];
  }

  /**
   * get Ios's message
   * @return \array[][][]
   * @author Amr
   */
  function getApns()
  {
    return [
      'apns' => [
        'payload' => [
          "aps" => [
//            "sound"=> "default",
            "mutable-content"=> 1,
            'alert' =>$this->getData()
          ],
        ]
      ]
    ];
  }

  /**
   * the bundle body that contains all FCM's
   * required data
   * @return array
   * @author Amr
   */
  private function getRequestBody()
  {

    $message = [
      "message" => [
      ]
    ];
    $message['message'] = array_merge($message['message'],$this->__destination(),
      [
//        'notification' =>   $this->getNotification(),
        'data' => $this->getData()],
      $this->getAndroid(),
      $this->getApns()
    );
    return $message;
  }

  /**
   * determine the destination of message
   * @return array
   * @author Amr
   */
  private function __destination()
  {
    if ($this->getToken())
      return ['token' => $this->getToken()];
    else if ($this->getTopic())
      return ['topic' => $this->getTopic()];
    return ['condition' => $this->getCondition()];
  }

  /**
   * send the message of FCM
   * @param \Closure|null $closure
   * @return mixed
   * @author Amr
   */
  function send(\Closure $closure = null)
  {

    $response = $this->getAuthorizedClient()->{$this->service()->get('method')}($this->service()->get('url'), ['json' => $this->getRequestBody()]);

    if ($response->getStatusCode() != 200)

          throw new \Exception('Firebase could not send the passed data');
      if ($closure) {

      return $closure($this->getResponse($response) , $this);
    }
    return $this->getResponse($response);
  }
}
