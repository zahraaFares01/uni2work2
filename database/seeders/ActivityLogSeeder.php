<?php

namespace Database\Seeders;

use App\Models\{StudentActivityLog, User};
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        
        $activities = [
            ['auth', ['login', 'logout', 'password_reset']],
            ['profile', ['update', 'view', 'delete']],
            ['job', ['apply', 'view', 'save']]
        ];

        foreach ($users as $user) {
            foreach (range(1, rand(5, 15)) as $i) {
                [$category, $actions] = $activities[array_rand($activities)];
                
                StudentActivityLog::create([
                    'user_id' => $user->id,
                    'category' => $category,
                    'action' => $actions[array_rand($actions)],
                    'ip_address' => fake()->ipv4,
                    'user_agent' => fake()->userAgent,
                    'created_at' => now()->subDays(rand(0, 30))
                ]);
            }
        }
    }
}