<?php
namespace Database\Seeders;
use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\Student;
use App\Models\JobListing;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ApplicationSeeder extends Seeder
{
    public function run()
    {
        $jobs = JobListing::active()->get();
        $students = Student::all();

        foreach ($students as $student) {
            $applications = $jobs->random(rand(1, 5));
            
            foreach ($applications as $job) {
                Application::create([
                    'student_id' => $student->id,
                    'job_listing_id' => $job->id,
                    'cover_letter' => fake()->paragraphs(3, true),
                    'status' => fake()->randomElement([
                        'pending', 'reviewed', 'interviewing', 'rejected', 'hired'
                    ]),
                    'fit_score' => rand(50, 100) / 100,
                    'applied_at' => Carbon::now()->subDays(rand(0, 30))
                ]);
            }
        }
    }
}