<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/YYYY_MM_DD_create_predicted_outcomes_table.php
return new class extends Migration {
    public function up()
    {
        Schema::create('predicted_outcomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('prediction_type', ['hire_probability', 'starting_salary', 'promotion_timeline']);
            $table->decimal('value', 10, 2); // Probability %, salary amount, etc.
            $table->decimal('confidence_score', 5, 2); // 0.00-1.00
            $table->string('model_version');
            $table->json('influencing_factors'); // {top_skills: [], gpa_impact: 0.2}
            $table->timestamp('predicted_at')->useCurrent();
            
            $table->index(['student_id', 'prediction_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('predicted_outcomes');
    }
};
