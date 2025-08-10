<?php

namespace Database\Seeders;

use App\Models\{User, Student, Employer, University};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            SystemSettingSeeder::class,
            UniversitySeeder::class,
            SkillSeeder::class,
            EmployerPackageSeeder::class,
        ]);

        $this->createEssentialAccounts();
        $this->command->info('✔ Production essentials seeded');
    }

    private function createEssentialAccounts()
    {
        // Platform Admin
        $admin = User::create([
            'name' => 'Platform Admin',
            'email' => 'admin@uni2work.com',
            'password' => Hash::make(env('ADMIN_PASSWORD', 'SecurePass123!')),
            'role' => 'platform_admin',
            'email_verified_at' => now(),
            'status' => 'active'
        ]);

        // University Admin
        $uniAdmin = User::create([
            'name' => 'University Admin',
            'email' => 'uniadmin@uni2work.com',
            'password' => Hash::make(env('UNI_ADMIN_PASSWORD', 'UniPass123!')),
            'role' => 'university_admin',
            'email_verified_at' => now(),
            'status' => 'active'
        ]);

        // Test Student
        $studentUser = User::create([
            'name' => 'Test Student',
            'email' => 'student@uni2work.com',
            'password' => Hash::make('StudentPass123!'),
            'role' => 'student',
            'email_verified_at' => now(),
            'status' => 'active'
        ]);

        Student::create([
            'user_id' => $studentUser->id,
            'university_id' => University::first()->id,
            'major' => 'Computer Science',
            'graduation_year' => now()->year + 1,
            'gpa' => 3.7
        ]);

        // Test Employer
        $employerUser = User::create([
            'name' => 'Test Employer',
            'email' => 'employer@uni2work.com',
            'password' => Hash::make('EmployerPass123!'),
            'role' => 'employer',
            'email_verified_at' => now(),
            'status' => 'active'
        ]);

        Employer::create([
            'user_id' => $employerUser->id,
            'company_name' => 'Tech Innovations Inc',
            'industry' => 'Technology'
        ]);
    }
}