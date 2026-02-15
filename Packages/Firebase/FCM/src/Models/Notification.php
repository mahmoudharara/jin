<?php


namespace Firebase\FCM\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Notification extends Model
{
  use SoftDeletes;

  protected $table = 'fcm_notifications';

  protected $fillable = [
    'id',
    'model_id',
    'model_type',
    'title',
    'body',
    'image',
    'seen_at',
    'type',
    'payload',
      'url','category_id','position','item_id','steering_type'
  ];

  protected $hidden = ['model_id', 'model_type', 'topic', 'condition'];
  protected $casts = ['payload' => 'array'];

  /***
   * @param $q
   * @param Request $request
   * @return mixed
   * don't delete this scope Amr (mahmoud)
   */
  public function scopeSearch($q, Request $request)
  {
    return $q;
  }
}
