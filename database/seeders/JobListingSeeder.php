<?php

namespace Database\Seeders;

use App\Models\{JobListing, Employer, Skill};
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class JobListingSeeder extends Seeder
{
    private $jobTitles = [
        'Software Engineer', 'Data Analyst', 'UX Designer',
        'Marketing Specialist', 'Financial Analyst', 'DevOps Engineer',
        'Product Manager', 'Cybersecurity Specialist', 'Cloud Architect'
    ];
    
    private $benefits = [
        'Health insurance', 'Remote work options', 
        'Professional development budget', 'Stock options',
        'Flexible hours', 'Unlimited PTO', 'Wellness program'
    ];

    public function run()
    {
        $employers = Employer::all();
        $skills = Skill::all();
        
        foreach ($employers as $employer) {
            $jobCount = rand(1, $employer->subscription->package->job_listings_limit ?? 5);
            
            for ($i = 0; $i < $jobCount; $i++) {
                $isRemote = (bool)rand(0, 1);
                $isPremium = $employer->subscription->package->is_premium;
                
                $job = JobListing::create([
                    'employer_id' => $employer->id,
                    'title' => $this->getJobTitle(),
                    'description' => $this->generateDescription(),
                    'requirements' => $this->generateRequirements(),
                    'benefits' => json_encode(Arr::random($this->benefits, rand(2, 4))),
                    'job_type' => Arr::random(['full_time', 'part_time', 'contract', 'internship']),
                    // Fix: define $jobTitle so it can be used for salary_range
                    'salary_range' => $this->generateSalaryRange($job['title'] ?? $this->getJobTitle()),
                    'is_remote' => $isRemote,
                    'location' => $isRemote ? 'Remote' : $employer->location,
                    'status' => 'active',
                    'is_featured' => $isPremium && rand(0, 1),
                    'posted_at' => now()->subDays(rand(0, 30))
                ]);
                
                // Attach skills
                $job->skills()->attach($skills->random(rand(3, 6))->pluck('id'));
            }
        }
    }

    private function getJobTitle(): string
    {
        $levels = ['Junior', 'Senior', 'Lead', '', 'Principal'];
        return trim(Arr::random($levels) . ' ' . Arr::random($this->jobTitles));
    }
    
    private function generateSalaryRange(string $title): string
    {
        $base = match(true) {
            str_contains($title, 'Senior') => rand(90, 130),
            str_contains($title, 'Lead') || str_contains($title, 'Principal') => rand(120, 180),
            str_contains($title, 'Junior') => rand(50, 80),
            default => rand(70, 110)
        };
        
        return '$' . $base . 'K - $' . ($base + rand(20, 50)) . 'K';
    }
    
    private function generateDescription(): string 
    {
        return implode("\n\n", [
            fake()->paragraph(3, true), // Company intro
            fake()->paragraph(4, true), // Role description
            fake()->paragraph(2, true)  // Team context
        ]);
    }
    
    private function generateRequirements(): string
    {
        $requirements = [];
        
        for ($i = 0; $i < rand(4, 8); $i++) {
            $requirements[] = fake()->sentence(rand(6, 12));
        }
        
        return implode("\n", $requirements);
    }
}