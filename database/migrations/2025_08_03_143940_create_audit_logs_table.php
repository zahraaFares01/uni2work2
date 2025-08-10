<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('properties')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps(6); // Microsecond precision
            
            // Existing indexes
            $table->index(['user_id', 'event']);
            $table->index(['model_type', 'model_id']);
            
            // Performance optimizations
            $table->index(['event', 'created_at']); // For event-based audit analysis
            $table->index(['model_type', 'event']); // For model-based event tracking
            $table->index(['user_id', 'created_at']); // For user's audit timeline
            $table->index(['model_id', 'model_type']); // For specific model audit trail
            $table->index(['event', 'user_id']); // For user's event history
            $table->index(['created_at', 'event']); // For time-based event analysis
            $table->index(['ip_address', 'created_at']); // For IP-based audit tracking
            $table->index(['model_type', 'created_at']); // For model-based timeline
        });
    }

    public function down()
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('audit_logs');
    }
};