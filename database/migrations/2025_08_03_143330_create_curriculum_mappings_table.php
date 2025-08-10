<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('curriculum_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->string('program_name');
            $table->foreignId('course_id')->constrained();
            $table->json('skill_coverage');
            $table->unsignedInteger('credit_hours');
            $table->timestamps();
            
            $table->unique(['university_id', 'program_name', 'course_id']);
        });
    }

    public function down()
    {
        Schema::table('curriculum_mappings', function (Blueprint $table) {
            $table->dropForeign(['university_id']);
            $table->dropForeign(['course_id']);
        });
        Schema::dropIfExists('curriculum_mappings');
    }
};