<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffiliateRevenueTrackingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('affiliate_revenue_tracking')) {
            return;
        }

        Schema::create('affiliate_revenue_tracking', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->nullable();                     
            $table->unsignedInteger('affiliate_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('subscription_product_id')->nullable();
            $table->decimal('gross_revenue', 10, 2)->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('due_amount', 10, 2)->default(0);            
            $table->enum('event_type', ['purchase', 'renewal', 'cancellation','expired','restore'])->nullable();
            $table->dateTime('event_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('affiliate_revenue_tracking');
    }
}
