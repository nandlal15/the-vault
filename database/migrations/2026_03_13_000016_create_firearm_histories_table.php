<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirearmHistoriesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('firearm_histories')) {
            return;
        }

        Schema::create('firearm_histories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('transfer_id');
            $table->unsignedBigInteger('firearm_id')->nullable();
            $table->string('accessories_id')->nullable();
            $table->date('transfer_date');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('firearm_histories');
    }
}

