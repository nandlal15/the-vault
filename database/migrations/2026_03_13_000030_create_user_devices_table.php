<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserDevicesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('user_devices')) {
            return;
        }

        Schema::create('user_devices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('device_type')->nullable();
            $table->string('device_token')->nullable();
            $table->string('device_id', 250)->nullable();
            $table->integer('isdont_askon')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->index('user_id');
        });

        Schema::table('user_devices', function (Blueprint $table) {
            $table->foreign('user_id', 'delete_user_devices')
                ->references('id')
                ->on('users')
                ->onDelete('cascade')
                ->onUpdate('restrict');
        });
    }

    public function down()
    {
        Schema::table('user_devices', function (Blueprint $table) {
            $table->dropForeign('delete_user_devices');
        });

        Schema::dropIfExists('user_devices');
    }
}

