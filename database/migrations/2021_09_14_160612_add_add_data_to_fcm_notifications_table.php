<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAddDataToFcmNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fcm_notifications', function (Blueprint $table) {
          $table->string('item_id')->nullable();
          $table->string('category_id')->nullable();
          $table->string('steering_type')->nullable();
          $table->string('url')->nullable();
          $table->string('position')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fcm_notifications', function (Blueprint $table) {
            //
        });
    }
}
