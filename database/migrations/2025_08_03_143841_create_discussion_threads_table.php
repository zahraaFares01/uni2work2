<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('discussion_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('content');
            $table->enum('category', ['interview_prep', 'career_advice', 'course_help', 'industry_talk']);
            $table->unsignedInteger('view_count')->default(0);
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            // Existing indexes
            $table->index(['category', 'is_pinned']);
            $table->fullText(['title', 'content']);
            
            // Performance optimizations
            $table->index(['user_id', 'created_at']); // For user's thread history
            $table->index(['category', 'created_at']); // For category-based thread timeline
            $table->index(['view_count', 'created_at']); // For popular threads analytics
            $table->index(['is_pinned', 'created_at']); // For pinned threads management
            $table->index(['is_locked', 'category']); // For locked thread filtering
            $table->index(['user_id', 'category']); // For user's threads by category
            $table->index('deleted_at'); // For soft delete queries
            $table->index(['category', 'view_count']); // For category popularity
        });
    }

    public function down()
    {
        Schema::table('discussion_threads', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('discussion_threads');
    }
};