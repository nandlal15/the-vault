<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetachTransferAccessoriesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('detach_transfer_accessories')) {
            return;
        }

        Schema::create('detach_transfer_accessories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('accessories_id')->nullable();
            $table->unsignedBigInteger('firearm_id')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detach_transfer_accessories');
    }
}

