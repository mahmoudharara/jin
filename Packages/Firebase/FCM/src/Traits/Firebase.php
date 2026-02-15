<?php


namespace Firebase\FCM\Traits;


use Firebase\FCM\Models\Notification;
use Firebase\FCM\Models\Token;

trait Firebase
{
  /**
   * Get the user's image.
   */
  public function tokens()
  {
    return $this->morphMany(Token::class, 'model');
  }

  function notifications(){
    return $this->morphMany(Notification::class, 'model');
  }
}
