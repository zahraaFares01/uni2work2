<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema, DB};

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('activity_type');
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('device_info')->nullable();
            $table->date('log_date');
            $table->timestamps();
            
            // Existing indexes
            $table->index(['user_id', 'activity_type', 'log_date']);
            
            // Performance optimizations
            $table->index(['activity_type', 'log_date']); // For activity-based analytics
            $table->index(['user_id', 'log_date']); // For user's activity timeline
            $table->index(['log_date', 'activity_type']); // For date-based activity analysis
            $table->index(['target_id', 'activity_type']); // For target-based activity tracking
            $table->index(['user_id', 'created_at']); // For user's activity history
            $table->index(['activity_type', 'user_id']); // For activity-based user analysis
            $table->index(['ip_address', 'log_date']); // For IP-based activity tracking
            $table->index(['log_date', 'user_id']); // For daily user activity
        });
    }

    public function down()
    {
        Schema::table('student_activity_logs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('student_activity_logs');
    }
};