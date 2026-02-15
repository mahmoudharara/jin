<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NewItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('new_items', function (Blueprint $table) {
            $table->increments('id');
            $table->json('name')->nullable();
            $table->json('description')->nullable();
            $table->json('keyword')->nullable();
            $table->string('barcode')->nullable();
            $table->unsignedInteger('country_id')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('unit_id')->nullable();
            $table->unsignedInteger('brand_id')->nullable();
            $table->unsignedInteger('feature_id')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('sub_category_id')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedInteger('limit_store_buy')->default(1);
            $table->unsignedInteger('highest_quantity')->default(1);
            $table->double('price')->nullable()->default(0);
            $table->double('discount_price')->nullable()->default(0);
            $table->tinyInteger('is_active')->default(1);
            $table->unsignedInteger('ordered')->nullable();
            $table->string('image')->nullable();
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
        Schema::dropIfExists('new_items');
    }
}
