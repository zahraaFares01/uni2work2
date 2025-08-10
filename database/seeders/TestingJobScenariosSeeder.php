<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{JobListing, Application};

class TestingJobScenariosSeeder extends Seeder
{
    public function run()
    {
        // Create test job with known ID
        $job = JobListing::create([
            'id' => 9999,
            'employer_id' => 1,
            'title' => 'TEST JOB - DO NOT USE',
            'description' => 'This is a system test job',
            'status' => 'active'
        ]);

        // Create test applications
        Application::create([
            'job_listing_id' => $job->id,
            'student_id' => 2, // Test student
            'status' => 'submitted'
        ]);

        Application::create([
            'job_listing_id' => $job->id,
            'student_id' => 3, // Another student
            'status' => 'rejected'
        ]);
    }
}