<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('course_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('coverage_level')->default(0);
            $table->timestamps();
            
            $table->unique(['course_id', 'skill_id']);
            $table->index(['skill_id', 'coverage_level']);
        });
    }

    public function down()
    {
        Schema::table('course_skills', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['skill_id']);
        });
        Schema::dropIfExists('course_skills');
    }
};