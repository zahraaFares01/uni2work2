<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_required_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->enum('importance', ['required', 'preferred', 'bonus']);
            $table->unsignedInteger('minimum_experience')->nullable()->comment('In months');
            $table->timestamps();
            
            // Existing indexes
            $table->unique(['job_listing_id', 'skill_id']);
            
            // Performance optimizations
            $table->index(['job_listing_id', 'importance']); // For job's skill requirements
            $table->index(['skill_id', 'importance']); // For skill-based job analysis
            $table->index(['importance', 'minimum_experience']); // For experience-based filtering
            $table->index(['skill_id', 'minimum_experience']); // For skill experience requirements
            $table->index(['job_listing_id', 'minimum_experience']); // For job experience requirements
            $table->index(['skill_id', 'created_at']); // For skill demand tracking
            $table->index(['importance', 'skill_id']); // For importance-based skill analysis
        });
    }

    public function down()
    {
        Schema::table('job_required_skills', function (Blueprint $table) {
            $table->dropForeign(['job_listing_id']);
            $table->dropForeign(['skill_id']);
        });
        Schema::dropIfExists('job_required_skills');
    }
};