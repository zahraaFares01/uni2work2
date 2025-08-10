<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('website');
            $table->string('accreditation_status');
            $table->year('founded_year')->nullable();
            $table->string('logo_url')->nullable();
            $table->text('description')->nullable();
            $table->json('ranking_data')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Existing indexes
            $table->fullText(['name', 'location']);
            $table->index(['accreditation_status', 'founded_year']);
            
            // Performance optimizations
            $table->index(['location', 'accreditation_status']); // For location-based university search
            $table->index(['founded_year', 'accreditation_status']); // For age-based university filtering
            $table->index(['created_at', 'location']); // For university registration analytics
            $table->index('deleted_at'); // For soft delete queries
            $table->index(['name', 'location']); // For name-based search within locations
            $table->index(['accreditation_status', 'created_at']); // For accreditation status tracking
        });
    }

    public function down()
    {
        Schema::dropIfExists('universities');
    }
};