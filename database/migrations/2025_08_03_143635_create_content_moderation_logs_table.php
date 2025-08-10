<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('content_moderation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('moderator_id')->constrained('users')->cascadeOnDelete();
            $table->enum('action', ['delete', 'edit', 'ban', 'suspend', 'approve', 'flag']);
            $table->string('target_type');
            $table->unsignedBigInteger('target_id');
            $table->text('reason');
            $table->json('snapshot_before')->nullable();
            $table->json('snapshot_after')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestamps();
            
            $table->index(['target_type', 'target_id']);
            $table->index(['moderator_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::table('content_moderation_logs', function (Blueprint $table) {
            $table->dropForeign(['moderator_id']);
        });
        Schema::dropIfExists('content_moderation_logs');
    }
};