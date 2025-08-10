<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Student;
use App\Models\JobListing;
use App\Models\Application;
use App\Models\Roadmap;
use App\Observers\StudentObserver;
use App\Observers\JobListingObserver;
use App\Events\StudentAppliedToJob;
use App\Events\RoadmapCreated;
use App\Listeners\NotifyStudentApplicationSubmitted;
use App\Listeners\NotifyRoadmapCreated;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Register Model Observers
        Student::observe(StudentObserver::class);
        JobListing::observe(JobListingObserver::class);

        // Register Events and Listeners
        Event::listen(
            StudentAppliedToJob::class,
            [NotifyStudentApplicationSubmitted::class, 'handle']
        );

        Event::listen(
            RoadmapCreated::class,
            [NotifyRoadmapCreated::class, 'handle']
        );

        // Register additional events for Application status changes
        Event::listen('application.status.changed', function ($application, $oldStatus, $newStatus) {
            // Handle application status change notifications
            $this->handleApplicationStatusChange($application, $oldStatus, $newStatus);
        });

        // Register events for skill verification
        Event::listen('skill.verified', function ($studentSkill) {
            // Handle skill verification notifications
            $this->handleSkillVerification($studentSkill);
        });

        // Register events for job listing view count updates
        Event::listen('job.viewed', function ($jobListing) {
            // Handle job view count updates
            $this->handleJobViewed($jobListing);
        });
    }

    /**
     * Handle application status change notifications
     */
    private function handleApplicationStatusChange($application, $oldStatus, $newStatus): void
    {
        $student = $application->student;
        $jobListing = $application->jobListing;

        // Notify student about status change
        \App\Models\Notification::create([
            'user_id' => $student->user_id,
            'type' => 'application_status_changed',
            'title' => 'Application Status Updated',
            'message' => "Your application for '{$jobListing->title}' has been updated from {$oldStatus} to {$newStatus}.",
            'notifiable_type' => 'App\Models\Application',
            'notifiable_id' => $application->id,
            'action_url' => "/student/applications/{$application->id}"
        ]);

        // Notify employer about status change (if status is positive)
        if (in_array($newStatus, ['under_review', 'interviewing', 'offered'])) {
            \App\Models\Notification::create([
                'user_id' => $jobListing->employer->user_id,
                'type' => 'application_status_changed',
                'title' => 'Application Status Updated',
                'message' => "Application from {$student->user->name} for '{$jobListing->title}' has been updated to {$newStatus}.",
                'notifiable_type' => 'App\Models\Application',
                'notifiable_id' => $application->id,
                'action_url' => "/employer/applications/{$application->id}"
            ]);
        }
    }

    /**
     * Handle skill verification notifications
     */
    private function handleSkillVerification($studentSkill): void
    {
        try {
            $student = $studentSkill->student;
            $skill = $studentSkill->skill;

            if (!$student || !$skill) {
                Log::warning('Skill verification notification failed: Missing student or skill', [
                    'student_skill_id' => $studentSkill->id
                ]);
                return;
            }

            // Notify student about skill verification
            \App\Models\Notification::create([
                'user_id' => $student->user_id,
                'type' => 'skill_verified',
                'title' => 'Skill Verified',
                'message' => "Your {$skill->name} skill has been verified by your university.",
                'notifiable_type' => 'App\Models\Skill',
                'notifiable_id' => $skill->id,
                'action_url' => "/student/skills"
            ]);

            // Notify university admin about skill verification
            if ($student->university) {
                $universityAdmins = $student->university->admins ?? collect();
                foreach ($universityAdmins as $admin) {
                    \App\Models\Notification::create([
                        'user_id' => $admin->user_id,
                        'type' => 'skill_verified',
                        'title' => 'Skill Verification Completed',
                        'message' => "{$student->user->name}'s {$skill->name} skill has been verified.",
                        'notifiable_type' => 'App\Models\Skill',
                        'notifiable_id' => $skill->id,
                        'action_url' => "/admin/students/{$student->id}/skills"
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error in skill verification notification: ' . $e->getMessage());
        }
    }

    /**
     * Handle job view count updates
     */
    private function handleJobViewed($jobListing): void
    {
        // Increment view count
        $jobListing->increment('view_count');

        // Log the view activity
        \App\Models\AuditLog::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'event' => 'job_listing_viewed',
            'model_type' => 'App\Models\JobListing',
            'model_id' => $jobListing->id,
            'properties' => [
                'job_listing_id' => $jobListing->id,
                'employer_id' => $jobListing->employer_id,
                'title' => $jobListing->title
            ]
        ]);
    }
}
