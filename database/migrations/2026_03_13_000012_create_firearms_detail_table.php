<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirearmsDetailTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('firearms_detail')) {
            return;
        }

        Schema::create('firearms_detail', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('firearm_name')->nullable();
            $table->integer('firearm_category_id')->nullable();
            $table->string('model_name')->nullable();
            $table->string('serial_number')->nullable();
            $table->integer('manufacturer_id')->nullable();
            $table->string('firearm_condition')->nullable();
            $table->float('firearm_market_value')->default(0);
            $table->float('firearm_cost')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('deleted_at')->default(0);
            $table->date('delete_date')->nullable();
            $table->tinyInteger('is_transfer')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('firearms_detail');
    }
}

