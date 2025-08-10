<?php

namespace App\Observers;

use App\Models\Student;
use App\Models\AuditLog;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class StudentObserver
{
    /**
     * Handle the Student "created" event.
     */
    public function created(Student $student): void
    {
        // Log the creation
        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => 'student_created',
            'model_type' => Student::class,
            'model_id' => $student->id,
            'properties' => [
                'student_id' => $student->id,
                'university_id' => $student->university_id,
                'graduation_year' => $student->graduation_year,
                'major' => $student->major
            ]
        ]);

        // Create welcome notification for the student
        if ($student->user) {
            Notification::create([
                'user_id' => $student->user_id,
                'type' => 'student_welcome',
                'title' => 'Welcome to Uni2Work!',
                'message' => 'Your student profile has been created successfully. Complete your profile to get started.',
                'notifiable_type' => Student::class,
                'notifiable_id' => $student->id,
                'action_url' => '/student/profile'
            ]);
        }

        // Notify university admin about new student
        if ($student->university) {
            $universityAdmins = $student->university->admins ?? collect();
            foreach ($universityAdmins as $admin) {
                Notification::create([
                    'user_id' => $admin->user_id,
                    'type' => 'new_student_enrolled',
                    'title' => 'New Student Enrolled',
                    'message' => "New student {$student->user->name} has enrolled in {$student->university->name}",
                    'notifiable_type' => Student::class,
                    'notifiable_id' => $student->id,
                    'action_url' => "/admin/students/{$student->id}"
                ]);
            }
        }
    }

    /**
     * Handle the Student "updated" event.
     */
    public function updated(Student $student): void
    {
        $changes = $student->getChanges();
        $original = $student->getOriginal();

        // Log significant changes
        if (isset($changes['graduation_year']) || isset($changes['major']) || isset($changes['gpa'])) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'event' => 'student_updated',
                'model_type' => Student::class,
                'model_id' => $student->id,
                'properties' => [
                    'changes' => $changes,
                    'original' => array_intersect_key($original, $changes)
                ]
            ]);
        }

        // Notify about significant profile updates
        if (isset($changes['graduation_year']) || isset($changes['major'])) {
            Notification::create([
                'user_id' => $student->user_id,
                'type' => 'profile_updated',
                'title' => 'Profile Updated',
                'message' => 'Your student profile has been updated. This may affect your job recommendations.',
                'notifiable_type' => Student::class,
                'notifiable_id' => $student->id,
                'action_url' => '/student/profile'
            ]);
        }
    }

    /**
     * Handle the Student "deleted" event.
     */
    public function deleted(Student $student): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => 'student_deleted',
            'model_type' => Student::class,
            'model_id' => $student->id,
            'properties' => [
                'student_id' => $student->id,
                'university_id' => $student->university_id,
                'graduation_year' => $student->graduation_year,
                'major' => $student->major
            ]
        ]);

        // Notify university admin about student deletion
        if ($student->university) {
            $universityAdmins = $student->university->admins ?? collect();
            foreach ($universityAdmins as $admin) {
                Notification::create([
                    'user_id' => $admin->user_id,
                    'type' => 'student_deleted',
                    'title' => 'Student Profile Deleted',
                    'message' => "Student {$student->user->name} has been removed from {$student->university->name}",
                    'notifiable_type' => Student::class,
                    'notifiable_id' => $student->id
                ]);
            }
        }
    }

    /**
     * Handle the Student "restored" event.
     */
    public function restored(Student $student): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => 'student_restored',
            'model_type' => Student::class,
            'model_id' => $student->id,
            'properties' => [
                'student_id' => $student->id,
                'university_id' => $student->university_id
            ]
        ]);

        // Notify student about profile restoration
        Notification::create([
            'user_id' => $student->user_id,
            'type' => 'profile_restored',
            'title' => 'Profile Restored',
            'message' => 'Your student profile has been restored successfully.',
            'notifiable_type' => Student::class,
            'notifiable_id' => $student->id,
            'action_url' => '/student/profile'
        ]);
    }
} 