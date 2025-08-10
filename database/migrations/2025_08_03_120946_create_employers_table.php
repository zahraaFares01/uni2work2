<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('industry');
            $table->enum('company_size', ['1-10', '11-50', '51-200', '201-500', '501+']);
            $table->string('website');
            $table->string('company_reg_number')->nullable();
            $table->string('logo_url')->nullable();
            $table->text('description');
            $table->string('hr_contact_email');
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verification_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Existing indexes
            $table->fullText(['company_name', 'industry']);
            $table->index(['is_verified', 'created_at']);
            
            // Performance optimizations
            $table->index(['industry', 'is_verified']); // For industry-based employer search
            $table->index(['company_size', 'is_verified']); // For size-based filtering
            $table->index(['is_verified', 'verification_date']); // For verification tracking
            $table->index(['created_at', 'industry']); // For industry growth analytics
            $table->index('deleted_at'); // For soft delete queries
            $table->index(['user_id', 'is_verified']); // For user-verification relationship
        });
    }

    public function down()
    {
        Schema::table('employers', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('employers');
    }
};