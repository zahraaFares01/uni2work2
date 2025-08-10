<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_listing_id')->constrained()->cascadeOnDelete();
            $table->text('cover_letter');
            $table->json('application_answers')->nullable();
            $table->enum('status', ['applied', 'under_review', 'interviewing', 'offered', 'rejected']);
            $table->decimal('fit_score', 5, 2);
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            
            // Existing indexes
            $table->index(['student_id', 'fit_score']);
            $table->index(['job_listing_id', 'status']);
            
            // Performance optimizations
            $table->index(['status', 'applied_at']); // For status-based application tracking
            $table->index(['student_id', 'status']); // For student's application status
            $table->index(['fit_score', 'status']); // For fit score-based filtering
            $table->index(['applied_at', 'status']); // For date-based application analytics
            $table->index(['job_listing_id', 'applied_at']); // For job-specific application timeline
            $table->index(['rejected_by', 'status']); // For rejection tracking
            $table->index(['student_id', 'applied_at']); // For student's application history
            $table->index(['status', 'fit_score', 'applied_at']); // For advanced application analytics
        });
    }

    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['job_listing_id']);
            $table->dropForeign(['rejected_by']);
        });
        Schema::dropIfExists('applications');
    }
};