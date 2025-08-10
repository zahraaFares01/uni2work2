<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
       Schema::create('notifications', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('type');
        $table->string('title');
        $table->text('message');
        $table->nullableMorphs('notifiable');  // creates columns + index
        $table->boolean('is_read')->default(false);
        $table->string('action_url')->nullable();
        $table->timestamps();

        // Existing indexes
        $table->index(['user_id', 'is_read']);
        
        // Performance optimizations
        $table->index(['user_id', 'created_at']); // For user's notification timeline
        $table->index(['type', 'user_id']); // For type-based notification filtering
        $table->index(['is_read', 'created_at']); // For unread notification tracking
        $table->index(['notifiable_type', 'notifiable_id']); // For polymorphic relationship queries
        $table->index(['user_id', 'type', 'is_read']); // For user's notification by type
        $table->index(['created_at', 'user_id']); // For recent notifications
        $table->index(['user_id', 'notifiable_type']); // For user's notifications by model type
    });
    }

    public function down()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropMorphs('notifiable');
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('notifications');
    }
};