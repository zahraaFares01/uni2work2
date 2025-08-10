<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TestingSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔧 Seeding test-specific data...');
        
        $this->call([
            MinimalTestAccountsSeeder::class,
            TestingJobScenariosSeeder::class
        ]);

        // Generate test API tokens
        if (app()->environment('testing')) {
            \App\Models\User::where('email', 'test@example.com')
                ->first()
                ?->createToken('testing-token');
        }

        $this->command->info('✅ Test data seeded successfully!');
    }
}