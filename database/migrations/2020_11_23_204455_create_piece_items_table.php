<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePieceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('piece_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('piece_id')->nullable();
            $table->unsignedInteger('related_to')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('sub_category_id')->nullable();
            $table->unsignedInteger('group_id')->nullable();
            $table->unsignedInteger('brand_id')->nullable();
            $table->unsignedInteger('item_id')->nullable();
            $table->json('locations')->nullable();
            $table->string('link')->nullable();
            $table->string('image')->nullable();
            $table->unsignedTinyInteger('is_active')->nullable()->default(1);
            $table->unsignedInteger('position')->nullable();
            $table->timestamps();
            $table->softDeletes();
//            'piece_id','image','department_id','link','group_id'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('piece_items');
    }
}
