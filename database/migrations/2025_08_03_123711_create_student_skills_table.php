<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->enum('proficiency_level', ['beginner', 'intermediate', 'advanced', 'expert']);
            $table->boolean('verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();
            
            // Existing indexes
            $table->unique(['student_id', 'skill_id']);
            $table->index(['skill_id', 'verified']);
            
            // Performance optimizations
            $table->index(['student_id', 'proficiency_level']); // For student's skill proficiency
            $table->index(['skill_id', 'proficiency_level']); // For skill-based proficiency analysis
            $table->index(['verified', 'proficiency_level']); // For verified skill filtering
            $table->index(['student_id', 'verified']); // For student's verified skills
            $table->index(['skill_id', 'created_at']); // For skill adoption tracking
            $table->index(['proficiency_level', 'verified']); // For proficiency-based verification
            $table->index(['student_id', 'created_at']); // For student's skill development timeline
        });
    }

    public function down()
    {
        Schema::table('student_skills', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['skill_id']);
        });
        Schema::dropIfExists('student_skills');
    }
};