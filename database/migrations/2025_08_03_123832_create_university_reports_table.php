<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('university_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('university_admins')->cascadeOnDelete();
            $table->enum('report_type', ['skills_gap', 'placement', 'curriculum', 'alumni', 'employment']);
            $table->json('filters');
            $table->string('report_hash')->unique();
            $table->string('file_path')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            
            $table->index(['admin_id', 'report_type']);
            $table->index(['status', 'generated_at']);
        });
    }

    public function down()
    {
        Schema::table('university_reports', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
        });
        Schema::dropIfExists('university_reports');
    }
};