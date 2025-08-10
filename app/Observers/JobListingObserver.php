<?php

namespace App\Observers;

use App\Models\JobListing;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class JobListingObserver
{
    /**
     * Handle the JobListing "created" event.
     */
    public function created(JobListing $jobListing): void
    {
        // Log the creation
        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => 'job_listing_created',
            'model_type' => JobListing::class,
            'model_id' => $jobListing->id,
            'properties' => [
                'job_listing_id' => $jobListing->id,
                'employer_id' => $jobListing->employer_id,
                'title' => $jobListing->title,
                'location' => $jobListing->location,
                'job_type' => $jobListing->job_type,
                'experience_level' => $jobListing->experience_level
            ]
        ]);

        // Notify employer about job listing creation
        if ($jobListing->employer && $jobListing->employer->user) {
            Notification::create([
                'user_id' => $jobListing->employer->user_id,
                'type' => 'job_listing_created',
                'title' => 'Job Listing Created',
                'message' => "Your job listing '{$jobListing->title}' has been created successfully.",
                'notifiable_type' => JobListing::class,
                'notifiable_id' => $jobListing->id,
                'action_url' => "/employer/jobs/{$jobListing->id}"
            ]);
        }

        // Notify relevant students about new job opportunity
        $this->notifyRelevantStudents($jobListing);
    }

    /**
     * Handle the JobListing "updated" event.
     */
    public function updated(JobListing $jobListing): void
    {
        $changes = $jobListing->getChanges();
        $original = $jobListing->getOriginal();

        // Log significant changes
        if (isset($changes['title']) || isset($changes['location']) || isset($changes['is_active'])) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'event' => 'job_listing_updated',
                'model_type' => JobListing::class,
                'model_id' => $jobListing->id,
                'properties' => [
                    'changes' => $changes,
                    'original' => array_intersect_key($original, $changes)
                ]
            ]);
        }

        // Notify employer about job listing updates
        if (isset($changes['title']) || isset($changes['location'])) {
            Notification::create([
                'user_id' => $jobListing->employer->user_id,
                'type' => 'job_listing_updated',
                'title' => 'Job Listing Updated',
                'message' => "Your job listing '{$jobListing->title}' has been updated.",
                'notifiable_type' => JobListing::class,
                'notifiable_id' => $jobListing->id,
                'action_url' => "/employer/jobs/{$jobListing->id}"
            ]);
        }

        // If job became active, notify relevant students
        if (isset($changes['is_active']) && $changes['is_active'] === true) {
            $this->notifyRelevantStudents($jobListing);
        }
    }

    /**
     * Handle the JobListing "deleted" event.
     */
    public function deleted(JobListing $jobListing): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => 'job_listing_deleted',
            'model_type' => JobListing::class,
            'model_id' => $jobListing->id,
            'properties' => [
                'job_listing_id' => $jobListing->id,
                'employer_id' => $jobListing->employer_id,
                'title' => $jobListing->title
            ]
        ]);

        // Notify employer about job listing deletion
        if ($jobListing->employer && $jobListing->employer->user) {
            Notification::create([
                'user_id' => $jobListing->employer->user_id,
                'type' => 'job_listing_deleted',
                'title' => 'Job Listing Deleted',
                'message' => "Your job listing '{$jobListing->title}' has been deleted.",
                'notifiable_type' => JobListing::class,
                'notifiable_id' => $jobListing->id
            ]);
        }

        // Notify applicants about job listing deletion
        foreach ($jobListing->applications as $application) {
            Notification::create([
                'user_id' => $application->student->user_id,
                'type' => 'job_listing_deleted',
                'title' => 'Job Listing No Longer Available',
                'message' => "The job listing '{$jobListing->title}' you applied for has been removed.",
                'notifiable_type' => JobListing::class,
                'notifiable_id' => $jobListing->id,
                'action_url' => '/student/applications'
            ]);
        }
    }

    /**
     * Handle the JobListing "restored" event.
     */
    public function restored(JobListing $jobListing): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => 'job_listing_restored',
            'model_type' => JobListing::class,
            'model_id' => $jobListing->id,
            'properties' => [
                'job_listing_id' => $jobListing->id,
                'employer_id' => $jobListing->employer_id
            ]
        ]);

        // Notify employer about job listing restoration
        if ($jobListing->employer && $jobListing->employer->user) {
            Notification::create([
                'user_id' => $jobListing->employer->user_id,
                'type' => 'job_listing_restored',
                'title' => 'Job Listing Restored',
                'message' => "Your job listing '{$jobListing->title}' has been restored.",
                'notifiable_type' => JobListing::class,
                'notifiable_id' => $jobListing->id,
                'action_url' => "/employer/jobs/{$jobListing->id}"
            ]);
        }
    }

    /**
     * Notify relevant students about new job opportunity
     */
    private function notifyRelevantStudents(JobListing $jobListing): void
    {
        // Find students with matching skills or location
        $relevantStudents = Student::with(['user', 'skills'])
            ->where('graduation_year', '>=', now()->year)
            ->where(function ($query) use ($jobListing) {
                $query->where('location', 'like', "%{$jobListing->location}%")
                      ->orWhereHas('skills', function ($skillQuery) use ($jobListing) {
                          $skillQuery->whereIn('skill_id', $jobListing->requiredSkills->pluck('skill_id'));
                      });
            })
            ->limit(50) // Limit to avoid spam
            ->get();

        foreach ($relevantStudents as $student) {
            Notification::create([
                'user_id' => $student->user_id,
                'type' => 'new_job_opportunity',
                'title' => 'New Job Opportunity',
                'message' => "A new {$jobListing->job_type} position as {$jobListing->title} is available in {$jobListing->location}.",
                'notifiable_type' => JobListing::class,
                'notifiable_id' => $jobListing->id,
                'action_url' => "/jobs/{$jobListing->id}"
            ]);
        }
    }
} 