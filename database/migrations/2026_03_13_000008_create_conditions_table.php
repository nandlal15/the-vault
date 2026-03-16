<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConditionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('conditions')) {
            return;
        }

        Schema::create('conditions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('condition_title')->nullable();
            $table->tinyInteger('deleted_at')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('conditions');
    }
}

