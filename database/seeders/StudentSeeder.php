<?php

namespace Database\Seeders;

use App\Models\{Student, University};
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $universities = University::all();
        
        Student::factory()->count(200)->create([
            'university_id' => fn() => $universities->random()->id,
            'major' => fn() => fake()->randomElement([
                'Computer Science', 'Business', 'Engineering', 
                'Data Science', 'Design', 'Finance'
            ]),
            'gpa' => fn() => round(rand(250, 400) / 100, 2)
        ]);
        
        $this->command->info('✔ 200 students created');
    }
}