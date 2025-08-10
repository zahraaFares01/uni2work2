<?php

// SkillSeeder.php
namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run()
    {
        $skills = [
            ['name' => 'PHP', 'category' => 'technical'],
            ['name' => 'React', 'category' => 'technical'],
            ['name' => 'Project Management', 'category' => 'management'],
            ['name' => 'Communication', 'category' => 'soft'],
            ['name' => 'Data Analysis', 'category' => 'analytics'],
            ['name' => 'Machine Learning', 'category' => 'ai'],
            ['name' => 'UI/UX Design', 'category' => 'design'],
            ['name' => 'Financial Modeling', 'category' => 'finance']
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'name' => $skill['name'],
                'category' => $skill['category'],
                'market_demand_score' => rand(70, 100),
                'description' => "Professional skill in {$skill['name']}"
            ]);
        }
    }
}