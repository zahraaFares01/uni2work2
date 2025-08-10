<?php

namespace Database\Seeders;

use App\Models\{Course, Skill};
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    private $platforms = ['Coursera', 'edX', 'Udemy', 'Pluralsight', 'LinkedIn Learning'];

    public function run()
    {
        $skills = Skill::all();

        $courses = [
            [
                'name' => 'Advanced Web Development with Laravel',
                'provider' => $this->platforms[array_rand($this->platforms)],
                'duration_weeks' => 6,
                'difficulty' => 'intermediate',
                'skills_covered' => $skills->whereIn('name', ['PHP', 'Laravel'])->pluck('id')
            ],
            [
                'name' => 'Data Science Fundamentals',
                'provider' => $this->platforms[array_rand($this->platforms)],
                'duration_weeks' => 8,
                'difficulty' => 'beginner',
                'skills_covered' => $skills->whereIn('name', ['Python', 'Data Analysis'])->pluck('id')
            ]
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }

        // Generate additional courses
        Course::factory()
            ->count(15)
            ->create(['skills_covered' => $skills->random(3)->pluck('id')]);
    }
}