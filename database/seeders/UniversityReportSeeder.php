<?php

namespace Database\Seeders;

use App\Models\{UniversityReport, University};
use Illuminate\Database\Seeder;

class UniversityReportSeeder extends Seeder
{
    private $reportTypes = [
        'skills_gap_analysis',
        'employment_outcomes',
        'industry_trends',
        'student_engagement'
    ];

    public function run()
    {
        $universities = University::all();

        foreach ($universities as $university) {
            // Create quarterly reports
            foreach (range(1, 4) as $quarter) {
                UniversityReport::create([
                    'university_id' => $university->id,
                    'report_type' => $this->reportTypes[array_rand($this->reportTypes)],
                    'title' => "Q{$quarter} {$university->name} Analytics Report",
                    'generated_at' => now()->subMonths(3 * $quarter),
                    'data' => $this->generateReportData($university),
                    'status' => 'published'
                ]);
            }

            // Create comprehensive annual report
            UniversityReport::create([
                'university_id' => $university->id,
                'report_type' => 'annual_comprehensive',
                'title' => "Annual Report - {$university->name}",
                'generated_at' => now()->subYear(),
                'data' => $this->generateAnnualReportData($university),
                'status' => 'published'
            ]);
        }
    }

    private function generateReportData($university): array
    {
        return [
            'metrics' => [
                'student_employment_rate' => rand(70, 95),
                'top_skills_gap' => ['AI', 'Cloud Computing', 'Data Visualization'][rand(0, 2)],
                'employer_satisfaction' => rand(80, 100)
            ],
            'insights' => "This report highlights {$university->name}'s performance..."
        ];
    }

    private function generateAnnualReportData($university): array
    {
        return [
            'annual_metrics' => [
                'overall_employment_rate' => rand(75, 98),
                'average_salary' => rand(45000, 85000),
                'top_employers' => ['TechCorp', 'InnovateInc', 'GlobalTech', 'StartupHub'],
                'graduation_rate' => rand(85, 99),
                'industry_placement' => [
                    'technology' => rand(30, 60),
                    'finance' => rand(15, 35),
                    'healthcare' => rand(10, 25),
                    'education' => rand(5, 20)
                ]
            ],
            'skills_analysis' => [
                'most_demanded_skills' => ['Python', 'React', 'Data Analysis', 'Cloud Computing'],
                'skills_gap_areas' => ['AI/ML', 'Cybersecurity', 'DevOps'],
                'emerging_skills' => ['Blockchain', 'IoT', 'Quantum Computing']
            ],
            'employer_feedback' => [
                'satisfaction_score' => rand(80, 100),
                'top_concerns' => ['Communication Skills', 'Practical Experience', 'Industry Knowledge'],
                'recommendations' => ['More Internships', 'Industry Projects', 'Soft Skills Training']
            ],
            'student_outcomes' => [
                'average_time_to_employment' => rand(1, 6) . ' months',
                'career_path_success_rate' => rand(70, 95),
                'alumni_network_growth' => rand(10, 50) . '%'
            ],
            'insights' => "Annual comprehensive analysis for {$university->name} showing overall performance, industry trends, and strategic recommendations for continuous improvement."
        ];
    }
}