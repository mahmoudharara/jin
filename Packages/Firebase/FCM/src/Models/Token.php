<?php


namespace Firebase\FCM\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Token extends Model
{
  use SoftDeletes;

  protected $table = 'fcm_tokens';

  protected $fillable = [
    'id',
    'token',
    'device',
    'model_id',
    'model_type'
  ];

  /**
   * Get the parent model
   * @author Amr
   */
  public function model()
  {
    return $this->morphTo();
  }
}
