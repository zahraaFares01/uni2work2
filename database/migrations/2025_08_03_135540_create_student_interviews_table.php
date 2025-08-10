<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_listing_id')->nullable()->constrained()->nullOnDelete();
            $table->text('preparation_notes')->nullable();
            $table->json('questions')->nullable();
            $table->json('feedback')->nullable();
            $table->enum('result', ['pending', 'positive', 'negative', 'neutral'])->default('pending');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['student_id', 'scheduled_at']);
        });
    }

    public function down()
    {
        Schema::table('student_interviews', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['job_listing_id']);
        });
        Schema::dropIfExists('student_interviews');
    }
};