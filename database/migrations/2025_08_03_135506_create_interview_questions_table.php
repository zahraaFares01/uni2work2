<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('interview_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->enum('category', ['technical', 'behavioral', 'situational', 'company_culture']);
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->text('sample_answer')->nullable();
            $table->json('keywords')->nullable();
            $table->unsignedInteger('usage_count')->default(0);
            $table->timestamps();
            
            $table->fullText('question');
            $table->index(['category', 'difficulty']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('interview_questions');
    }
};