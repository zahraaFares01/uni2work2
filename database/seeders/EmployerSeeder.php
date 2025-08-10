<?php

namespace Database\Seeders;

use App\Models\{Employer, User};
use Illuminate\Database\Seeder;

class EmployerSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('role', 'employer')->get();
        
        foreach ($users as $user) {
            Employer::create([
                'user_id' => $user->id,
                'company_name' => fake()->company(),
                'industry' => fake()->randomElement([
                    'Technology', 'Finance', 'Healthcare', 
                    'Education', 'Manufacturing'
                ]),
                'company_size' => fake()->randomElement(['1-10', '11-50', '51-200', '201-500'])
            ]);
        }
        
        $this->command->info('✔ Employers created for all employer users');
    }
}