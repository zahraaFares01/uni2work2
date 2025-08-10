<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('provider');
            $table->string('duration');
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced']);
            $table->string('url');
            $table->text('description');
            $table->decimal('cost', 8, 2)->default(0.00);
            $table->unsignedInteger('average_rating')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['provider', 'difficulty_level']);
            $table->fullText(['name', 'description']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('courses');
    }
};