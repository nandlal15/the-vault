<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users')) {
            return;
        }

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('affiliate_id')->nullable();
            $table->string('campaign_code')->nullable();
            $table->string('user_name', 150)->nullable();
            $table->string('email')->unique();
            $table->tinyInteger('is_free')->default(1)->comment("1 => Free plan active, 0 => Free plan expire");
            $table->tinyInteger('is_premium')->default(0)->comment("1 => Premium plan active, 0 => Premium plan expire");
            $table->string('promo_code')->nullable();
            $table->string('subscription_plan_id')->nullable();
            $table->boolean('is_subscription_expired')->default(0)->comment("0=not expired,1=expired");
            $table->bigInteger('firearm_count')->default(10);
            $table->tinyInteger('deleted_at')->default(0);
            $table->string('password');
            $table->string('profile_picture')->nullable();
            $table->string('profile_idcard')->nullable();
            $table->string('latitude', 150)->nullable();
            $table->string('longitude', 150)->nullable();
            $table->tinyInteger('is_two_factor')->default(0);
            $table->tinyInteger('status')->default(0);
            $table->string('address', 666)->nullable();
            $table->tinyInteger('otp_verify')->default(0);
            $table->date('dob')->nullable();
            $table->string('mobile', 100)->nullable();
            $table->tinyInteger('location_status')->default(1);
            $table->tinyInteger('notification_status')->default(1);
            $table->tinyInteger('bio_metric')->default(0);
            $table->string('remember_token', 100)->nullable();
            $table->text('bio')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('country_code')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->tinyInteger('online')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
