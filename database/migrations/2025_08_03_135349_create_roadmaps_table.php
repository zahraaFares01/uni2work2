<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('roadmaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('career_goal');
            $table->string('target_job_title');
            $table->string('target_industry');
            $table->enum('current_stage', ['exploration', 'preparation', 'application', 'interviewing', 'offer']);
            $table->json('milestones')->nullable();
            $table->timestamps();
            
            // Existing indexes
            $table->index(['student_id', 'current_stage']);
            
            // Performance optimizations
            $table->index(['target_industry', 'current_stage']); // For industry-based roadmap analysis
            $table->index(['career_goal', 'current_stage']); // For goal-based stage tracking
            $table->index(['student_id', 'created_at']); // For student's roadmap timeline
            $table->index(['current_stage', 'created_at']); // For stage progression analytics
            $table->index(['target_job_title', 'target_industry']); // For job-industry relationship
            $table->index(['student_id', 'target_industry']); // For student's industry focus
            $table->index(['current_stage', 'target_industry']); // For industry-stage analytics
        });
    }

    public function down()
    {
        Schema::table('roadmaps', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
        });
        Schema::dropIfExists('roadmaps');
    }
};