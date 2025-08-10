<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('talent_pool_student', function (Blueprint $table) {
        $table->id();
        $table->foreignId('talent_pool_id')->constrained()->cascadeOnDelete();
        $table->foreignId('student_id')->constrained()->cascadeOnDelete();
        $table->timestamps(6);
        
        // Existing indexes
        $table->unique(['talent_pool_id', 'student_id']);
        
        // Performance optimizations
        $table->index(['talent_pool_id', 'created_at']); // For talent pool growth analytics
        $table->index(['student_id', 'created_at']); // For student's pool membership timeline
        $table->index(['talent_pool_id', 'student_id', 'created_at']); // For pool-student relationship tracking
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talent_pool_student');
    }
};
