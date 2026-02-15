<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePiecesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pieces', function (Blueprint $table) {
            $table->increments('id');
            $table->json('title')->nullable();
            $table->json('description')->nullable();
            $table->json('banner')->nullable();
            $table->json('locations')->nullable();
            $table->string('image1')->nullable();
            $table->string('image2')->nullable();
            $table->string('image3')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('sub_category_id')->nullable();
            $table->unsignedInteger('group_id')->nullable();
            $table->unsignedTinyInteger('type')->default(1);
            $table->unsignedTinyInteger('is_active')->default(1);
            $table->unsignedInteger('position')->nullable();
            $table->timestamps();
            $table->softDeletes();

//            $table->json('name')->nullable();
//            $table->unsignedTinyInteger('type')->default(1);
//            $table->unsignedTinyInteger('related_to')->default(1);
//            $table->unsignedInteger('related_id');
//            $table->unsignedTinyInteger('display_as')->default(1);
//            $table->unsignedTinyInteger('is_active')->default(1);
//            $table->string('link')->nullable();
//            $table->timestamp('starts_at')->nullable();
//            $table->timestamp('ends_at')->nullable();
//            $table->unsignedInteger('position')->nullable();
//            $table->timestamps();
//            $table->softDeletes();

//            'display_as',
//        'piece_type',
//        'group_id',
//        'department_id',
//        'link',
//        'related_to',
//        'position',
//        'available_locales',
//        'is_active',
//        'auth_type',
//        'sub_category_id',
//        'available_gender',
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pieces');
    }
}
