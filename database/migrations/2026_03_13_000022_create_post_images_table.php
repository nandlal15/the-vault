<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostImagesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('post_images')) {
            return;
        }

        Schema::create('post_images', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('post_id')->nullable();
            $table->string('images')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('deleted_at')->default(0);
            $table->timestamp('updated_at');
            $table->timestamp('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('post_images');
    }
}

