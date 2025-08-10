<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Platform Admin
        User::create([
            'name' => 'Platform Admin',
            'email' => 'admin@uni2work.com',
            'password' => Hash::make(env('ADMIN_PASSWORD', Str::random(16))),
            'role' => 'platform_admin',
            'email_verified_at' => now(),
            'status' => 'active',
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null
        ]);

        // University Admin
        User::create([
            'name' => 'University Admin',
            'email' => 'uniadmin@uni2work.com',
            'password' => Hash::make(env('UNI_ADMIN_PASSWORD', Str::random(16))),
            'role' => 'university_admin',
            'email_verified_at' => now(),
            'status' => 'active'
        ]);

        // Generate test users with configurable count
        $userCount = max(10, env('SEED_USER_COUNT', 50));
        User::factory()->count($userCount)->create();
    }
}