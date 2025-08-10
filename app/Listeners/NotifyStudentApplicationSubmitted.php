<?php

namespace App\Listeners;

use App\Events\StudentAppliedToJob;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyStudentApplicationSubmitted
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(StudentAppliedToJob $event): void
    {
        $application = $event->application;
        $student = $event->student;
        $jobListing = $event->jobListing;

        // Notify student about successful application
        Notification::create([
            'user_id' => $student->user_id,
            'type' => 'application_submitted',
            'title' => 'Application Submitted Successfully',
            'message' => "Your application for '{$jobListing->title}' at {$jobListing->employer->company_name} has been submitted.",
            'notifiable_type' => 'App\Models\Application',
            'notifiable_id' => $application->id,
            'action_url' => "/student/applications/{$application->id}"
        ]);

        // Notify employer about new application
        if ($jobListing->employer && $jobListing->employer->user) {
            Notification::create([
                'user_id' => $jobListing->employer->user_id,
                'type' => 'new_application_received',
                'title' => 'New Application Received',
                'message' => "{$student->user->name} has applied for '{$jobListing->title}' position.",
                'notifiable_type' => 'App\Models\Application',
                'notifiable_id' => $application->id,
                'action_url' => "/employer/applications/{$application->id}"
            ]);
        }

        // Log activity for student
        $student->activityLogs()->create([
            'user_id' => $student->user_id,
            'activity_type' => 'job_application_submitted',
            'target_id' => $application->id,
            'log_date' => now()->toDateString()
        ]);
    }
} 