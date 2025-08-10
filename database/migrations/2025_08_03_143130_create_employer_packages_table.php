<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employer_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('job_postings_limit');
            $table->unsignedInteger('talent_pool_limit');
            $table->boolean('analytics_access')->default(false);
            $table->boolean('premium_support')->default(false);
            $table->json('branding_options')->nullable();
            $table->decimal('price', 8, 2);
            $table->string('billing_cycle');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['price', 'is_active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('employer_packages');
    }
};