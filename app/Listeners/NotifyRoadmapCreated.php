<?php

namespace App\Listeners;

use App\Events\RoadmapCreated;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyRoadmapCreated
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
    public function handle(RoadmapCreated $event): void
    {
        $roadmap = $event->roadmap;
        $student = $event->student;

        // Notify student about roadmap creation
        Notification::create([
            'user_id' => $student->user_id,
            'type' => 'roadmap_created',
            'title' => 'Career Roadmap Created',
            'message' => "Your career roadmap for '{$roadmap->career_goal}' has been created. Start working on your goals!",
            'notifiable_type' => 'App\Models\Roadmap',
            'notifiable_id' => $roadmap->id,
            'action_url' => "/student/roadmap/{$roadmap->id}"
        ]);

        // Log activity for student
        $student->activityLogs()->create([
            'user_id' => $student->user_id,
            'activity_type' => 'roadmap_created',
            'target_id' => $roadmap->id,
            'log_date' => now()->toDateString()
        ]);

        // Create milestone notifications based on roadmap stage
        $this->createMilestoneNotifications($roadmap, $student);
    }

    /**
     * Create milestone notifications based on roadmap stage
     */
    private function createMilestoneNotifications($roadmap, $student): void
    {
        $milestones = [
            'exploration' => [
                'title' => 'Career Exploration Phase',
                'message' => 'Start exploring different career paths and industries. Research job requirements and market trends.',
                'action_url' => '/student/career-exploration'
            ],
            'preparation' => [
                'title' => 'Skill Preparation Phase',
                'message' => 'Focus on developing the skills needed for your target role. Consider taking relevant courses.',
                'action_url' => '/student/skills-development'
            ],
            'application' => [
                'title' => 'Application Phase',
                'message' => 'Start applying to relevant positions. Polish your resume and prepare for interviews.',
                'action_url' => '/student/job-applications'
            ],
            'interviewing' => [
                'title' => 'Interview Phase',
                'message' => 'Practice interview skills and prepare for technical assessments.',
                'action_url' => '/student/interview-prep'
            ],
            'offer' => [
                'title' => 'Offer Negotiation Phase',
                'message' => 'Review offers carefully and negotiate terms that work for you.',
                'action_url' => '/student/offer-negotiation'
            ]
        ];

        if (isset($milestones[$roadmap->current_stage])) {
            $milestone = $milestones[$roadmap->current_stage];
            
            Notification::create([
                'user_id' => $student->user_id,
                'type' => 'roadmap_milestone',
                'title' => $milestone['title'],
                'message' => $milestone['message'],
                'notifiable_type' => 'App\Models\Roadmap',
                'notifiable_id' => $roadmap->id,
                'action_url' => $milestone['action_url']
            ]);
        }
    }
} 