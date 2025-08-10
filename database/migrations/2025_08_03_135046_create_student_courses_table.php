<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['planned', 'in_progress', 'completed', 'dropped']);
            $table->unsignedInteger('progress_percentage')->default(0);
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Existing indexes
            $table->index(['student_id', 'status']);
            $table->index(['course_id', 'completed_at']);
            
            // Performance optimizations
            $table->index(['student_id', 'progress_percentage']); // For student's course progress
            $table->index(['course_id', 'status']); // For course enrollment status
            $table->index(['status', 'progress_percentage']); // For progress-based filtering
            $table->index(['student_id', 'completed_at']); // For student's completed courses
            $table->index(['course_id', 'progress_percentage']); // For course progress analytics
            $table->index(['started_at', 'status']); // For course start tracking
            $table->index(['student_id', 'started_at']); // For student's course timeline
            $table->index(['status', 'created_at']); // For enrollment status tracking
        });
    }

    public function down()
    {
        Schema::table('student_courses', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['course_id']);
        });
        Schema::dropIfExists('student_courses');
    }
};