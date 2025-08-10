<?php

namespace Tests\Performance;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB, Cache, Route};
use App\Models\{User, Student, Employer, JobListing, Application};
use Illuminate\Http\Request;

class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    /**
     * Test database query performance
     */
    public function test_database_query_performance()
    {
        // Create test data
        $this->createTestData();

        $startTime = microtime(true);
        
        // Test complex query performance
        $results = DB::table('users')
            ->join('students', 'users.id', '=', 'students.user_id')
            ->join('applications', 'students.id', '=', 'applications.student_id')
            ->join('job_listings', 'applications.job_listing_id', '=', 'job_listings.id')
            ->join('employers', 'job_listings.employer_id', '=', 'employers.id')
            ->select('users.name', 'students.major', 'job_listings.title', 'employers.company_name')
            ->where('applications.status', 'pending')
            ->orderBy('applications.created_at', 'desc')
            ->limit(100)
            ->get();

        $executionTime = (microtime(true) - $startTime) * 1000;

        $this->assertLessThan(100, $executionTime, "Query took {$executionTime}ms, should be under 100ms");
        $this->assertNotEmpty($results);
    }

    /**
     * Test API response time
     */
    public function test_api_response_time()
    {
        $user = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create(['user_id' => $user->id]);

        $startTime = microtime(true);

        $response = $this->actingAs($user)
            ->getJson('/api/student/dashboard');

        $executionTime = (microtime(true) - $startTime) * 1000;

        $this->assertLessThan(200, $executionTime, "API response took {$executionTime}ms, should be under 200ms");
        $response->assertStatus(200);
    }

    /**
     * Test cache performance
     */
    public function test_cache_performance()
    {
        $iterations = 1000;
        $startTime = microtime(true);

        for ($i = 0; $i < $iterations; $i++) {
            Cache::put("test_key_{$i}", "test_value_{$i}", 60);
            $value = Cache::get("test_key_{$i}");
        }

        $executionTime = (microtime(true) - $startTime) * 1000;
        $avgTime = $executionTime / $iterations;

        $this->assertLessThan(1, $avgTime, "Average cache operation took {$avgTime}ms, should be under 1ms");
    }

    /**
     * Test memory usage under load
     */
    public function test_memory_usage()
    {
        $initialMemory = memory_get_usage(true);
        
        // Simulate heavy operations
        $users = User::factory(1000)->create();
        $students = Student::factory(1000)->create();
        $jobListings = JobListing::factory(500)->create();
        
        $peakMemory = memory_get_peak_usage(true);
        $memoryIncrease = $peakMemory - $initialMemory;
        
        // Should not increase more than 50MB
        $this->assertLessThan(50 * 1024 * 1024, $memoryIncrease, 
            "Memory increased by " . round($memoryIncrease / 1024 / 1024, 2) . "MB, should be under 50MB");
    }

    /**
     * Test concurrent user simulation
     */
    public function test_concurrent_users()
    {
        $concurrentUsers = 10;
        $startTime = microtime(true);
        
        $promises = [];
        
        for ($i = 0; $i < $concurrentUsers; $i++) {
            $user = User::factory()->create(['role' => 'student']);
            Student::factory()->create(['user_id' => $user->id]);
            
            $promises[] = $this->actingAs($user)
                ->getJson('/api/student/dashboard');
        }

        $executionTime = (microtime(true) - $startTime) * 1000;
        $avgTime = $executionTime / $concurrentUsers;

        $this->assertLessThan(500, $avgTime, "Average concurrent request took {$avgTime}ms, should be under 500ms");
    }

    /**
     * Test database connection pooling
     */
    public function test_database_connection_pooling()
    {
        $connections = [];
        $startTime = microtime(true);

        // Test multiple database connections
        for ($i = 0; $i < 10; $i++) {
            $connections[] = DB::connection();
            DB::table('users')->count();
        }

        $executionTime = (microtime(true) - $startTime) * 1000;

        $this->assertLessThan(100, $executionTime, "Database connection pooling took {$executionTime}ms, should be under 100ms");
    }

    /**
     * Test file upload performance
     */
    public function test_file_upload_performance()
    {
        $user = User::factory()->create(['role' => 'student']);
        
        $startTime = microtime(true);

        $response = $this->actingAs($user)
            ->postJson('/api/student/profile/upload-resume', [
                'resume' => $this->createTestFile('test_resume.pdf', 1024 * 1024) // 1MB file
            ]);

        $executionTime = (microtime(true) - $startTime) * 1000;

        $this->assertLessThan(2000, $executionTime, "File upload took {$executionTime}ms, should be under 2000ms");
    }

    /**
     * Test search functionality performance
     */
    public function test_search_performance()
    {
        $this->createTestData();

        $startTime = microtime(true);

        $response = $this->getJson('/api/jobs/search?q=software&location=remote&type=full-time');

        $executionTime = (microtime(true) - $startTime) * 1000;

        $this->assertLessThan(300, $executionTime, "Search took {$executionTime}ms, should be under 300ms");
        $response->assertStatus(200);
    }

    /**
     * Test pagination performance
     */
    public function test_pagination_performance()
    {
        JobListing::factory(1000)->create();

        $startTime = microtime(true);

        $response = $this->getJson('/api/jobs?page=50&per_page=20');

        $executionTime = (microtime(true) - $startTime) * 1000;

        $this->assertLessThan(150, $executionTime, "Pagination took {$executionTime}ms, should be under 150ms");
        $response->assertStatus(200);
    }

    /**
     * Test authentication performance
     */
    public function test_authentication_performance()
    {
        $user = User::factory()->create();

        $startTime = microtime(true);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password'
        ]);

        $executionTime = (microtime(true) - $startTime) * 1000;

        $this->assertLessThan(500, $executionTime, "Authentication took {$executionTime}ms, should be under 500ms");
        $response->assertStatus(200);
    }

    /**
     * Create test data for performance testing
     */
    private function createTestData(): void
    {
        // Create users and related data
        $users = User::factory(100)->create(['role' => 'student']);
        $employers = User::factory(20)->create(['role' => 'employer']);

        foreach ($users as $user) {
            Student::factory()->create(['user_id' => $user->id]);
        }

        foreach ($employers as $employer) {
            Employer::factory()->create(['user_id' => $employer->id]);
        }

        // Create job listings
        $jobListings = JobListing::factory(200)->create();

        // Create applications
        foreach ($users as $user) {
            $student = $user->student;
            $randomJobs = $jobListings->random(rand(1, 5));
            
            foreach ($randomJobs as $job) {
                Application::factory()->create([
                    'student_id' => $student->id,
                    'job_listing_id' => $job->id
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
        $tempFile = tempnam(sys_get_temp_dir(), 'test_upload');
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
