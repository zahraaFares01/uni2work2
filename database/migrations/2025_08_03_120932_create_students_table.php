<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->string('phone', 20);
            $table->string('location');
            $table->year('graduation_year');
            $table->enum('degree_type', ['associate', 'bachelor', 'master', 'phd']);
            $table->string('major');
            $table->decimal('gpa', 3, 2)->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_picture')->nullable();
            $table->string('resume_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->json('social_links')->nullable();
            $table->timestamps();
            
            // Existing indexes
            $table->index('university_id');
            $table->index(['graduation_year', 'location']);
            
            // Performance optimizations
            $table->index(['location', 'graduation_year']); // For location-based student search
            $table->index(['degree_type', 'graduation_year']); // For degree-based filtering
            $table->index(['major', 'graduation_year']); // For major-based analytics
            $table->index(['gpa', 'graduation_year']); // For GPA-based filtering
            $table->index(['university_id', 'graduation_year']); // For university-specific analytics
            $table->index(['created_at', 'university_id']); // For enrollment tracking
        });
    }

    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['university_id']);
        });
        Schema::dropIfExists('students');
    }
};