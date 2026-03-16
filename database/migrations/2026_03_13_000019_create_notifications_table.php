<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('notifications')) {
            return;
        }

        Schema::create('notifications', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('receiver_id')->nullable();
            $table->unsignedBigInteger('report_post_id')->nullable();
            $table->string('title', 250)->nullable();
            $table->string('notification_type', 50)->nullable();
            $table->string('sender_name')->nullable();
            $table->text('description');
            $table->tinyInteger('is_read')->default(0);
            $table->enum('transfer_request', ['pending', 'accepted', 'rejected'])->nullable();
            $table->text('data')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}

