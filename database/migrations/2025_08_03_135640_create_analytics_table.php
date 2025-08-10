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
        Schema::create('analytics', function (Blueprint $table) {
        $table->id();
        $table->enum('type', ['platform', 'job', 'university', 'skill']);
        $table->unsignedBigInteger('related_id')->nullable();
        $table->string('metric_name');
        $table->decimal('metric_value', 15, 4);
        $table->date('recorded_date');
        $table->timestamps(6);
        
        $table->index(['type', 'recorded_date']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics');
    }
};
