<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DevAccountsSeeder extends Seeder
{
    public function run()
    {
        // Developer Admin Account
        User::create([
            'name' => 'Dev Admin',
            'email' => 'dev@uni2work.com',
            'password' => Hash::make('devpassword'),
            'role' => 'platform_admin',
            'email_verified_at' => now()
        ]);

        // QA Tester Account
        User::create([
            'name' => 'QA Tester',
            'email' => 'qa@uni2work.com',
            'password' => Hash::make('qapassword'),
            'role' => 'university_admin',
            'email_verified_at' => now()
        ]);
    }
}