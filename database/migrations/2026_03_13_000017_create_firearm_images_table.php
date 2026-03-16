<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirearmImagesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('firearm_images')) {
            return;
        }

        Schema::create('firearm_images', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('firearm_id')->nullable();
            $table->unsignedBigInteger('accessory_id')->nullable();
            $table->string('image');
            $table->tinyInteger('status')->default(1);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('firearm_images');
    }
}

