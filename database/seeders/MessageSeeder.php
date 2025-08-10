<?php

namespace Database\Seeders;

use App\Models\{Message, User};
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();

        // Create direct messages
        foreach ($users as $sender) {
            $recipient = $users->where('id', '!=', $sender->id)->random();
            
            Message::factory()
                ->count(rand(1, 3))
                ->create([
                    'sender_id' => $sender->id,
                    'receiver_id' => $recipient->id,
                    'read_at' => rand(0, 1) ? now() : null
                ]);
        }

        // Create some system messages
        $admin = User::where('email', 'admin@uni2work.com')->first();
        
        foreach ($users->random(10) as $user) {
            Message::create([
                'sender_id' => $admin->id,
                'receiver_id' => $user->id,
                'subject' => 'Welcome to Uni2Work+!',
                'content' => 'Thank you for joining our platform...',
                'is_system_message' => true,
                'read_at' => now()
            ]);
        }
    }
}