<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MinimalTestAccountsSeeder extends Seeder
{
    private $testAccounts = [
        [
            'name' => 'QA Tester',
            'email' => 'qa@uni2work.test',
            'password' => 'password',
            'role' => 'platform_admin'
        ],
        [
            'name' => 'Test Student',
            'email' => 'student@uni2work.test',
            'password' => 'password',
            'role' => 'student'
        ],
        [
            'name' => 'Test Employer',
            'email' => 'employer@uni2work.test',
            'password' => 'password',
            'role' => 'employer'
        ]
    ];

    public function run()
    {
        foreach ($this->testAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                    'email_verified_at' => now()
                ]
            );
        }
    }
}