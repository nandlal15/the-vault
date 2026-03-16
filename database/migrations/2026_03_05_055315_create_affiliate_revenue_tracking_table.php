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
        Schema::create('affiliate_revenue_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates');
            $table->unsignedInteger('user_id')->nullable();            
            $table->integer('subscription_payment_id')->nullable();            
            $table->string('transaction_id')->nullable();
            $table->string('subscription_product_id')->nullable();
            $table->decimal('gross_revenue', 10, 2)->nullable();
            $table->decimal('affiliate_payout', 10, 2)->default(0);
            $table->enum('event_type', ['initial_purchase', 'renewal', 'cancellation', 'upgrade', 'downgrade'])->default('initial_purchase');
            $table->timestamp('event_date');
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
