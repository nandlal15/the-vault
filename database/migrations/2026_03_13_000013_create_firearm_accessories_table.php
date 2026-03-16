<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirearmAccessoriesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('firearm_accessories')) {
            return;
        }

        Schema::create('firearm_accessories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name')->nullable();
            $table->integer('firearm_id')->nullable();
            $table->integer('manufacturer_id')->nullable();
            $table->string('model_name')->nullable();
            $table->string('accessory_condition')->nullable();
            $table->float('market_value')->default(0);
            $table->float('cost')->default(0);
            $table->tinyInteger('deleted_at')->default(0);
            $table->date('delete_date')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('firearm_accessories');
    }
}

