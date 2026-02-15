<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFcmNotificationsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('fcm_notifications', function (Blueprint $table) {
        $table->increments('id');
      $table->nullableMorphs('model');
      $table->string('title')->nullable();
      $table->string('body')->nullable();
      $table->string('image')->nullable();
      $table->dateTime('seen_at')->nullable();
      $table->timestamps();
      $table->softDeletes();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('fcm_notifications');
  }
}
