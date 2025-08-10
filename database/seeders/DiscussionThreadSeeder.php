<?php

namespace Database\Seeders;

use App\Models\{DiscussionThread, User};
use Illuminate\Database\Seeder;

class DiscussionThreadSeeder extends Seeder
{
    private $categories = ['career-advice', 'interview-prep', 'skill-development', 'industry-news'];


    public function run()
    {
        $users = User::whereIn('role', ['student', 'employer'])->get();

        $threads = [
            [
                'title' => 'How to transition from academia to industry?',
                'category' => 'career-advice',
                'user_id' => $users->where('role', 'student')->random()->id,
                'content' => 'Looking for advice on making the switch after graduation...',
                'is_pinned' => true
            ],
            [
                'title' => 'Latest trends in AI recruitment',
                'category' => 'industry-news',
                'user_id' => $users->where('role', 'employer')->random()->id,
                'content' => 'Discussion about how AI is changing hiring practices...'
            ]
        ];

        foreach ($threads as $thread) {
            DiscussionThread::create($thread);
        }

        // Generate random threads
        DiscussionThread::factory()
            ->count(20)
            ->create(['user_id' => $users->random()->id]);
    }
}