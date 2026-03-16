<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserOtpsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('user_otps')) {
            return;
        }

        Schema::create('user_otps', function (Blueprint $table) {
            $table->increments('id');
            $table->string('email');
            $table->string('otp', 50);
            $table->timestamp('opt_expiry')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_otps');
    }
}

