<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('settings')) {
            return;
        }

        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('field_title');
            $table->string('field_name');
            $table->enum('field_type', ['text', 'image', 'number', 'url', 'date', 'email']);
            $table->string('value');
        });
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
}

