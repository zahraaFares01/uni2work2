<?php

namespace Database\Seeders;

use App\Models\{ThreadReply, DiscussionThread, User};
use Illuminate\Database\Seeder;

class ThreadReplySeeder extends Seeder
{
    public function run()
    {
        $threads = DiscussionThread::all();
        $users = User::all();

        foreach ($threads as $thread) {
            ThreadReply::factory()
                ->count(rand(2, 10))
                ->create([
                    'discussion_thread_id' => $thread->id,
                    'user_id' => $users->random()->id
                ]);
        }

        // Create some expert replies
        $expertUsers = $users->whereIn('role', ['university_admin', 'platform_admin']);
        
        foreach ($threads->random(5) as $thread) {
            ThreadReply::create([
                'discussion_thread_id' => $thread->id,
                'user_id' => $expertUsers->random()->id,
                'content' => 'As an expert in this field, I recommend...',
                'is_expert_answer' => true
            ]);
        }
    }
}