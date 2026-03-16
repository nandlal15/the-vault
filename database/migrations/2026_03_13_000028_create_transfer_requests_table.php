<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransferRequestsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('transfer_requests')) {
            return;
        }

        Schema::create('transfer_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('transfer_user_id')->nullable();
            $table->unsignedBigInteger('firearm_id')->nullable();
            $table->enum('transfer_status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transfer_requests');
    }
}

