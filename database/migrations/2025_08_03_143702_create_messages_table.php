<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $table->text('content');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->json('attachments')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Existing indexes
            $table->index(['sender_id', 'receiver_id']);
            $table->index(['is_read', 'created_at']);
            
            // Performance optimizations
            $table->index(['receiver_id', 'is_read']); // For user's unread messages
            $table->index(['sender_id', 'created_at']); // For sender's message history
            $table->index(['receiver_id', 'created_at']); // For receiver's message timeline
            $table->index(['read_at', 'receiver_id']); // For read message tracking
            $table->index(['sender_id', 'receiver_id', 'created_at']); // For conversation timeline
            $table->index(['is_read', 'receiver_id']); // For unread message count
            $table->index('deleted_at'); // For soft delete queries
            $table->index(['sender_id', 'is_read']); // For sender's read status
        });
    }

    public function down()
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['sender_id']);
            $table->dropForeign(['receiver_id']);
        });
        Schema::dropIfExists('messages');
    }
};