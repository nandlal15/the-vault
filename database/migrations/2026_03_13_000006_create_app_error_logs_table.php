<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppErrorLogsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('app_error_logs')) {
            return;
        }

        Schema::create('app_error_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('response')->nullable();
            $table->longText('error_msg')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('app_error_logs');
    }
}

