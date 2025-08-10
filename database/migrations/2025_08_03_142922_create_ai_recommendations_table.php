<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->enum('recommendation_type', ['job', 'course', 'skill', 'project']);
            $table->unsignedBigInteger('item_id');
            $table->decimal('score', 5, 2);
            $table->json('explanation');
            $table->string('model_version');
            $table->timestamp('generated_at')->useCurrent();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('viewed')->default(false);
            
            $table->index(['student_id', 'recommendation_type']);
            $table->index(['item_id', 'score']);
        });
    }

    public function down()
    {
        Schema::table('ai_recommendations', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
        });
        Schema::dropIfExists('ai_recommendations');
    }
};