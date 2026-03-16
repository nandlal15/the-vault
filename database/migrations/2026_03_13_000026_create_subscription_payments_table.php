<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionPaymentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('subscription_payments')) {
            return;
        }

        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->string('promo_code')->nullable();
            $table->string('platform', 100)->nullable();
            $table->string('transaction_id', 250)->nullable();
            $table->string('plan_id');
            $table->longText('receipt')->nullable();
            $table->string('amount', 100)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('currency_name', 200)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('subscription_payments');
    }
}

