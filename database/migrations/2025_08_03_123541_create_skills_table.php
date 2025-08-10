<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->enum('category', ['technical', 'soft', 'language', 'tool']);
            $table->text('description')->nullable();
            $table->string('icon_url')->nullable();
            $table->unsignedInteger('market_demand_score')->default(0);
            $table->timestamps();
            
            // Existing indexes
            $table->fullText(['name', 'description']);
            $table->index('category');
            
            // Performance optimizations
            $table->index(['market_demand_score', 'category']); // For demand-based skill filtering
            $table->index(['category', 'market_demand_score']); // For category-based demand analysis
            $table->index(['created_at', 'category']); // For skill growth analytics
            $table->index(['market_demand_score', 'created_at']); // For demand trend analysis
            $table->index(['name', 'category']); // For name-based search within categories
        });
    }

    public function down()
    {
        Schema::dropIfExists('skills');
    }
};