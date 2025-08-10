<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->enum('job_type', ['full_time', 'part_time', 'contract', 'internship']);
            $table->string('salary_range');
            $table->date('application_deadline');
            $table->boolean('is_remote')->default(false);
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'executive']);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('view_count')->default(0);
            $table->json('requirements');
            $table->timestamps();
            $table->softDeletes();
            
            // Existing indexes
            $table->index(['job_type', 'location']);
            $table->index(['is_active', 'application_deadline']);
            $table->fullText(['title', 'description']);
            
            // Performance optimizations
            $table->index(['location', 'is_active']); // For location-based job search
            $table->index(['experience_level', 'is_active']); // For experience-based filtering
            $table->index(['is_remote', 'is_active']); // For remote work filtering
            $table->index(['employer_id', 'is_active']); // For employer's active jobs
            $table->index(['created_at', 'is_active']); // For recent job listings
            $table->index(['view_count', 'created_at']); // For popular jobs analytics
            $table->index(['application_deadline', 'is_active']); // For deadline-based filtering
            $table->index('deleted_at'); // For soft delete queries
            $table->index(['job_type', 'experience_level', 'is_active']); // For advanced job search
        });
    }

    public function down()
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropForeign(['employer_id']);
        });
        Schema::dropIfExists('job_listings');
    }
};