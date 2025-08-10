<?php

namespace Database\Seeders;

use App\Models\UniversityReport;
use Illuminate\Database\Seeder;

class DataExportSeeder extends Seeder
{
    public function run()
    {
        $reports = [
            [
                'university_id' => 1,
                'report_type' => 'skills_analysis',
                'report_data' => json_encode(['student_count' => 150, 'skills_covered' => 25]),
                'generated_at' => now(),
                'status' => 'completed'
            ],
            [
                'university_id' => 1,
                'report_type' => 'employer_analytics',
                'report_data' => json_encode(['employer_count' => 45, 'job_postings' => 120]),
                'generated_at' => now(),
                'status' => 'completed'
            ]
        ];

        foreach ($reports as $report) {
            UniversityReport::create($report);
        }
    }
}