<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppSettingsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('app_settings')) {
            return;
        }

        Schema::create('app_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('android_version', 50)->default('1.0');
            $table->string('ios_version', 50)->default('1.0');
            $table->boolean('android_force_update')->default(1);
            $table->boolean('ios_force_update')->default(1);
            $table->boolean('is_maintenance')->default(0);
            $table->string('lookup_url');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('app_settings');
    }
}

