<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name_ar');
            $table->string('name_tr');
            $table->integer('category_id')->unsigned();
            $table->string('image');
            $table->string('details_ar');
            $table->string('details_tr');

            $table->float('price');
            $table->float('discount_price');

            $table->integer('unit_id')->unsigned();
            $table->integer('feature_id')->unsigned();
            $table->integer('user_id')->unsigned();
            $table->boolean('active');
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('category');
            $table->foreign('unit_id')->references('id')->on('units');
            $table->foreign('feature_id')->references('id')->on('features');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('items');
    }
}
