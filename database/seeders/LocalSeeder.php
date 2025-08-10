<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LocalSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            FakeDataSeeder::class,
            DevAccountsSeeder::class
        ]);

        if (isset($this->command)) {
            $this->command->info('Local development data seeded successfully!');
        }
    }
}