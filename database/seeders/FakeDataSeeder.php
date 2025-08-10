<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FakeDataSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🎭 Generating fake data...');
        
        $this->call([
            \Database\Seeders\UserSeeder::class,
            \Database\Seeders\JobListingSeeder::class,
            \Database\Seeders\ApplicationSeeder::class
        ]);

        // Generate 50 random users with factory
        \App\Models\User::factory()->count(50)->create();

        $this->command->info('✨ Fake data generation complete!');
    }
}