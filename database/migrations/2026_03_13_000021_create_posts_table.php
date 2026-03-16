<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('posts')) {
            return;
        }

        Schema::create('posts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_type')->default('user');
            $table->string('post_type');
            $table->string('post_title');
            $table->text('post_description')->nullable();
            $table->text('url')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('deleted_at')->default(0);
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
}

