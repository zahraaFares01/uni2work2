<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employer_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('employer_packages');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'canceled']);
            $table->string('stripe_subscription_id')->nullable();
            $table->string('payment_method')->nullable();
            $table->timestamps();
            
            // Existing indexes
            $table->index(['employer_id', 'payment_status']);
            
            // Performance optimizations
            $table->index(['payment_status', 'end_date']); // For subscription expiration tracking
            $table->index(['employer_id', 'end_date']); // For employer's subscription timeline
            $table->index(['start_date', 'payment_status']); // For subscription start analytics
            $table->index(['package_id', 'payment_status']); // For package popularity analysis
            $table->index(['end_date', 'payment_status']); // For upcoming renewals
            $table->index(['employer_id', 'start_date']); // For employer's subscription history
            $table->index(['payment_status', 'created_at']); // For payment status tracking
            $table->index(['stripe_subscription_id', 'payment_status']); // For Stripe integration
        });
    }

    public function down()
    {
        Schema::table('employer_subscriptions', function (Blueprint $table) {
            $table->dropForeign(['employer_id']);
            $table->dropForeign(['package_id']);
        });
        Schema::dropIfExists('employer_subscriptions');
    }
};