<?php

namespace Tests\Load;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB, Cache, Queue};
use App\Models\{User, Student, Employer, JobListing, Application};
use Illuminate\Http\Request;

class LoadTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test system under normal load
     */
    public function test_normal_load()
    {
        $this->createTestData(100, 20, 200); // 100 students, 20 employers, 200 jobs

        $startTime = microtime(true);
        $requests = 0;
        $errors = 0;

        // Simulate 100 concurrent requests
        for ($i = 0; $i < 100; $i++) {
            try {
                $user = User::where('role', 'student')->inRandomOrder()->first();
                
                $response = $this->actingAs($user)
                    ->getJson('/api/student/dashboard');
                
                if ($response->status() === 200) {
                    $requests++;
                } else {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
            }
        }

        $executionTime = microtime(true) - $startTime;
        $requestsPerSecond = $requests / $executionTime;
        $errorRate = ($errors / 100) * 100;

        $this->assertGreaterThan(10, $requestsPerSecond, "Should handle at least 10 requests per second");
        $this->assertLessThan(5, $errorRate, "Error rate should be less than 5%");
    }

    /**
     * Test system under high load
     */
    public function test_high_load()
    {
        $this->createTestData(500, 50, 1000);

        $startTime = microtime(true);
        $requests = 0;
        $errors = 0;

        // Simulate 500 concurrent requests
        for ($i = 0; $i < 500; $i++) {
            try {
                $user = User::where('role', 'student')->inRandomOrder()->first();
                
                $response = $this->actingAs($user)
                    ->getJson('/api/student/dashboard');
                
                if ($response->status() === 200) {
                    $requests++;
                } else {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
            }
        }

        $executionTime = microtime(true) - $startTime;
        $requestsPerSecond = $requests / $executionTime;
        $errorRate = ($errors / 500) * 100;

        $this->assertGreaterThan(5, $requestsPerSecond, "Should handle at least 5 requests per second under high load");
        $this->assertLessThan(10, $errorRate, "Error rate should be less than 10% under high load");
    }

    /**
     * Test database performance under load
     */
    public function test_database_load()
    {
        $this->createTestData(1000, 100, 2000);

        $startTime = microtime(true);
        $queries = 0;
        $slowQueries = 0;

        // Simulate heavy database operations
        for ($i = 0; $i < 100; $i++) {
            $queryStart = microtime(true);
            
            $results = DB::table('users')
                ->join('students', 'users.id', '=', 'students.user_id')
                ->join('applications', 'students.id', '=', 'applications.student_id')
                ->join('job_listings', 'applications.job_listing_id', '=', 'job_listings.id')
                ->select('users.name', 'students.major', 'job_listings.title')
                ->where('applications.status', 'pending')
                ->orderBy('applications.created_at', 'desc')
                ->limit(50)
                ->get();

            $queryTime = (microtime(true) - $queryStart) * 1000;
            $queries++;

            if ($queryTime > 100) { // Queries taking more than 100ms are considered slow
                $slowQueries++;
            }
        }

        $executionTime = microtime(true) - $startTime;
        $queriesPerSecond = $queries / $executionTime;
        $slowQueryRate = ($slowQueries / $queries) * 100;

        $this->assertGreaterThan(5, $queriesPerSecond, "Should execute at least 5 complex queries per second");
        $this->assertLessThan(20, $slowQueryRate, "Slow query rate should be less than 20%");
    }

    /**
     * Test memory usage under load
     */
    public function test_memory_usage_under_load()
    {
        $initialMemory = memory_get_usage(true);
        
        $this->createTestData(2000, 200, 5000);

        $peakMemory = memory_get_peak_usage(true);
        $memoryIncrease = $peakMemory - $initialMemory;

        // Should not increase more than 200MB
        $this->assertLessThan(200 * 1024 * 1024, $memoryIncrease, 
            "Memory increased by " . round($memoryIncrease / 1024 / 1024, 2) . "MB, should be under 200MB");
    }

    /**
     * Test concurrent user registration
     */
    public function test_concurrent_registration()
    {
        $startTime = microtime(true);
        $successful = 0;
        $failed = 0;

        // Simulate 50 concurrent registrations
        for ($i = 0; $i < 50; $i++) {
            try {
                $response = $this->postJson('/api/auth/register', [
                    'name' => "Test User {$i}",
                    'email' => "test{$i}@example.com",
                    'password' => 'SecurePassword123!',
                    'password_confirmation' => 'SecurePassword123!',
                    'role' => 'student'
                ]);

                if ($response->status() === 201) {
                    $successful++;
                } else {
                    $failed++;
                }
            } catch (\Exception $e) {
                $failed++;
            }
        }

        $executionTime = microtime(true) - $startTime;
        $registrationsPerSecond = $successful / $executionTime;
        $successRate = ($successful / 50) * 100;

        $this->assertGreaterThan(2, $registrationsPerSecond, "Should handle at least 2 registrations per second");
        $this->assertGreaterThan(80, $successRate, "Success rate should be greater than 80%");
    }

    /**
     * Test job search under load
     */
    public function test_job_search_load()
    {
        $this->createTestData(500, 50, 1000);

        $startTime = microtime(true);
        $requests = 0;
        $errors = 0;

        $searchTerms = ['software', 'developer', 'engineer', 'designer', 'manager'];

        // Simulate 200 concurrent job searches
        for ($i = 0; $i < 200; $i++) {
            try {
                $searchTerm = $searchTerms[array_rand($searchTerms)];
                
                $response = $this->getJson("/api/jobs/search?q={$searchTerm}&location=remote");
                
                if ($response->status() === 200) {
                    $requests++;
                } else {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
            }
        }

        $executionTime = microtime(true) - $startTime;
        $requestsPerSecond = $requests / $executionTime;
        $errorRate = ($errors / 200) * 100;

        $this->assertGreaterThan(10, $requestsPerSecond, "Should handle at least 10 search requests per second");
        $this->assertLessThan(5, $errorRate, "Error rate should be less than 5%");
    }

    /**
     * Test file upload under load
     */
    public function test_file_upload_load()
    {
        $user = User::factory()->create(['role' => 'student']);

        $startTime = microtime(true);
        $uploads = 0;
        $errors = 0;

        // Simulate 20 concurrent file uploads
        for ($i = 0; $i < 20; $i++) {
            try {
                $file = $this->createTestFile("resume_{$i}.pdf", 1024 * 512); // 512KB file
                
                $response = $this->actingAs($user)
                    ->postJson('/api/student/profile/upload-resume', [
                        'resume' => $file
                    ]);

                if ($response->status() === 200) {
                    $uploads++;
                } else {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
            }
        }

        $executionTime = microtime(true) - $startTime;
        $uploadsPerSecond = $uploads / $executionTime;
        $errorRate = ($errors / 20) * 100;

        $this->assertGreaterThan(1, $uploadsPerSecond, "Should handle at least 1 file upload per second");
        $this->assertLessThan(20, $errorRate, "Error rate should be less than 20%");
    }

    /**
     * Test API rate limiting under load
     */
    public function test_rate_limiting_under_load()
    {
        $user = User::factory()->create(['role' => 'student']);

        $startTime = microtime(true);
        $successful = 0;
        $rateLimited = 0;

        // Simulate rapid API calls
        for ($i = 0; $i < 200; $i++) {
            try {
                $response = $this->actingAs($user)
                    ->getJson('/api/student/dashboard');

                if ($response->status() === 200) {
                    $successful++;
                } elseif ($response->status() === 429) {
                    $rateLimited++;
                }
            } catch (\Exception $e) {
                // Handle exceptions
            }
        }

        $executionTime = microtime(true) - $startTime;
        $requestsPerSecond = $successful / $executionTime;

        $this->assertGreaterThan(5, $requestsPerSecond, "Should handle at least 5 requests per second");
        $this->assertGreaterThan(0, $rateLimited, "Should apply rate limiting under load");
    }

    /**
     * Test cache performance under load
     */
    public function test_cache_performance_under_load()
    {
        $startTime = microtime(true);
        $operations = 0;
        $errors = 0;

        // Simulate heavy cache operations
        for ($i = 0; $i < 1000; $i++) {
            try {
                $key = "test_key_{$i}";
                $value = "test_value_{$i}";
                
                Cache::put($key, $value, 60);
                $retrieved = Cache::get($key);
                
                if ($retrieved === $value) {
                    $operations++;
                } else {
                    $errors++;
                }
            } catch (\Exception $e) {
                $errors++;
            }
        }

        $executionTime = microtime(true) - $startTime;
        $operationsPerSecond = $operations / $executionTime;
        $errorRate = ($errors / 1000) * 100;

        $this->assertGreaterThan(100, $operationsPerSecond, "Should handle at least 100 cache operations per second");
        $this->assertLessThan(1, $errorRate, "Cache error rate should be less than 1%");
    }

    /**
     * Create test data for load testing
     */
    private function createTestData(int $studentCount, int $employerCount, int $jobCount): void
    {
        // Create students
        $students = User::factory($studentCount)->create(['role' => 'student']);
        foreach ($students as $student) {
            Student::factory()->create(['user_id' => $student->id]);
        }

        // Create employers
        $employers = User::factory($employerCount)->create(['role' => 'employer']);
        foreach ($employers as $employer) {
            Employer::factory()->create(['user_id' => $employer->id]);
        }

        // Create job listings
        $jobListings = JobListing::factory($jobCount)->create();

        // Create applications
        foreach ($students as $student) {
            $studentProfile = $student->student;
            $randomJobs = $jobListings->random(rand(1, 10));
            
            foreach ($randomJobs as $job) {
                Application::factory()->create([
                    'student_id' => $studentProfile->id,
                    'job_listing_id' => $job->id,
                    'status' => ['pending', 'reviewed', 'accepted', 'rejected'][array_rand([0, 1, 2, 3])]
                ]);
            }
        }
    }

    /**
     * Create a test file for upload testing
     */
    private function createTestFile(string $filename, int $size): \Illuminate\Http\UploadedFile
    {
        $content = str_repeat('A', $size);
        $tempFile = tempnam(sys_get_temp_dir(), 'load_test');
        file_put_contents($tempFile, $content);

        return new \Illuminate\Http\UploadedFile(
            $tempFile,
            $filename,
            'application/pdf',
            null,
            true
        );
    }
}
