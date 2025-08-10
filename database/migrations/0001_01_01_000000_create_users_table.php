<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['student', 'employer', 'university_admin', 'platform_admin']);
            $table->string('timezone')->default('UTC');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->string('locale', 10)->default('en');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            
            // Existing indexes
            $table->index('email');
            $table->index('role');
            $table->index(['status', 'created_at']);
            
            // Performance optimizations
            $table->index(['role', 'status']); // For role-based filtering with status
            $table->index(['status', 'updated_at']); // For status changes tracking
            $table->index(['created_at', 'role']); // For user registration analytics
            $table->index('deleted_at'); // For soft delete queries
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};