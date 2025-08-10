<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('thread_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thread_id')->constrained('discussion_threads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->unsignedInteger('upvotes')->default(0);
            $table->boolean('is_expert_answer')->default(false);
            $table->boolean('is_best_answer')->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['thread_id', 'is_best_answer']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::table('thread_replies', function (Blueprint $table) {
            $table->dropForeign(['thread_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('thread_replies');
    }
};