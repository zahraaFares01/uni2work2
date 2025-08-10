<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('project_title');
            $table->text('description');
            $table->json('skills_used');
            $table->json('media_urls');
            $table->date('project_date');
            $table->boolean('is_public')->default(false);
            $table->unsignedInteger('view_count')->default(0);
            $table->timestamps();
            
            $table->index(['student_id', 'is_public']);
            $table->fullText(['project_title', 'description']);
        });
    }

    public function down()
    {
        Schema::table('student_portfolios', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
        });
        Schema::dropIfExists('student_portfolios');
    }
};