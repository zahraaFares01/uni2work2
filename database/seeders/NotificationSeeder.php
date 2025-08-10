<?php

namespace Database\Seeders;

use App\Models\{Notification, User};
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $types = ['job_match', 'application_update', 'message_received', 'system_alert'];

        foreach ($users as $user) {
            foreach (range(1, rand(3, 8)) as $i) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => $types[array_rand($types)],
                    'title' => $this->generateTitle(),
                    'message' => fake()->sentence(12),
                    'is_read' => (bool)rand(0, 1),
                    'metadata' => json_encode(['dummy_id' => rand(1, 100)]),
                    'created_at' => now()->subDays(rand(0, 14))
                ]);
            }
        }
    }

    private function generateTitle(): string
    {
        $titles = [
            'New job matches your profile',
            'Application status updated',
            'You have a new message',
            'System maintenance scheduled'
        ];
        return $titles[array_rand($titles)];
    }
}