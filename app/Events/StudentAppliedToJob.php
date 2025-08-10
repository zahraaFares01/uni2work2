<?php

namespace App\Events;

use App\Models\Application;
use App\Models\Student;
use App\Models\JobListing;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StudentAppliedToJob
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $application;
    public $student;
    public $jobListing;

    /**
     * Create a new event instance.
     */
    public function __construct(Application $application)
    {
        $this->application = $application;
        $this->student = $application->student;
        $this->jobListing = $application->jobListing;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('student.' . $this->student->id),
            new PrivateChannel('employer.' . $this->jobListing->employer_id),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'application_id' => $this->application->id,
            'student_name' => $this->student->user->name,
            'job_title' => $this->jobListing->title,
            'employer_name' => $this->jobListing->employer->company_name,
            'applied_at' => $this->application->applied_at,
            'fit_score' => $this->application->fit_score
        ];
    }
} 