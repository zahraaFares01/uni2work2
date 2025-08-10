<?php

namespace App\Events;

use App\Models\Roadmap;
use App\Models\Student;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoadmapCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $roadmap;
    public $student;

    /**
     * Create a new event instance.
     */
    public function __construct(Roadmap $roadmap)
    {
        $this->roadmap = $roadmap;
        $this->student = $roadmap->student;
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
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'roadmap_id' => $this->roadmap->id,
            'career_goal' => $this->roadmap->career_goal,
            'target_job_title' => $this->roadmap->target_job_title,
            'target_industry' => $this->roadmap->target_industry,
            'current_stage' => $this->roadmap->current_stage,
            'created_at' => $this->roadmap->created_at
        ];
    }
} 