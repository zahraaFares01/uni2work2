<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alumni_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->enum('employment_status', ['employed', 'unemployed', 'self_employed', 'studying', 'other']);
            $table->string('job_title')->nullable();
            $table->string('company')->nullable();
            $table->string('industry')->nullable();
            $table->string('salary_range')->nullable();
            $table->year('graduation_year');
            $table->date('employment_start_date')->nullable();
            $table->boolean('is_volunteering')->default(false);
            $table->timestamps();
            
            $table->index(['university_id', 'graduation_year']);
            $table->index(['employment_status', 'industry']);
        });
    }

    public function down()
    {
        Schema::table('alumni_tracking', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['university_id']);
        });
        Schema::dropIfExists('alumni_tracking');
    }
};