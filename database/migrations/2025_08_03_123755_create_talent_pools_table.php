<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/YYYY_MM_DD_create_talent_pools_table.php
return new class extends Migration {
    public function up()
    {
        Schema::create('talent_pools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employer_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->json('filter_criteria'); // {skills: [], gpa: 3.0+, ...}
            $table->unsignedInteger('student_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps(6);
            
            $table->index(['employer_id', 'is_active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('talent_pools');
    }
};
