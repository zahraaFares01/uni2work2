<?php

namespace Tests\Acceptance;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{User, Student, Employer, JobListing, Application, Skill, University};

class UserAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test complete student registration and profile setup workflow
     */
    public function test_student_registration_workflow()
    {
        // Step 1: Student registration
        $response = $this->postJson('/api/auth/register', [
            'name' => 'John Doe',
            'email' => 'john.doe@university.edu',
            'password' => 'SecurePassword123!',
            'password_confirmation' => 'SecurePassword123!',
            'role' => 'student'
        ]);

        $response->assertStatus(201);
        $user = User::where('email', 'john.doe@university.edu')->first();
        $this->assertNotNull($user);

        // Step 2: Complete student profile
        $response = $this->actingAs($user)
            ->postJson('/api/student/profile/complete', [
                'university_id' => 1,
                'major' => 'Computer Science',
                'graduation_year' => 2024,
                'gpa' => 3.8,
                'phone' => '+1234567890',
                'preferred_location' => 'New York, NY',
                'preferred_job_type' => 'full-time'
            ]);

        $response->assertStatus(200);
        $this->assertNotNull($user->student);

        // Step 3: Add skills
        $response = $this->actingAs($user)
            ->postJson('/api/student/skills', [
                'skills' => [
                    ['skill_id' => 1, 'proficiency_level' => 'intermediate'],
                    ['skill_id' => 2, 'proficiency_level' => 'beginner']
                ]
            ]);

        $response->assertStatus(200);
        $this->assertEquals(2, $user->student->skills()->count());
    }

    /**
     * Test complete employer registration and job posting workflow
     */
    public function test_employer_registration_workflow()
    {
        // Step 1: Employer registration
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Jane Smith',
            'email' => 'jane.smith@techcompany.com',
            'password' => 'SecurePassword123!',
            'password_confirmation' => 'SecurePassword123!',
            'role' => 'employer'
        ]);

        $response->assertStatus(201);
        $user = User::where('email', 'jane.smith@techcompany.com')->first();

        // Step 2: Complete employer profile
        $response = $this->actingAs($user)
            ->postJson('/api/employer/profile/complete', [
                'company_name' => 'Tech Solutions Inc.',
                'industry' => 'Technology',
                'company_size' => '50-200',
                'website' => 'https://techsolutions.com',
                'description' => 'Leading technology solutions provider',
                'hr_contact_email' => 'hr@techsolutions.com'
            ]);

        $response->assertStatus(200);
        $this->assertNotNull($user->employer);

        // Step 3: Post a job listing
        $response = $this->actingAs($user)
            ->postJson('/api/employer/jobs', [
                'title' => 'Senior Software Engineer',
                'description' => 'We are looking for a talented software engineer...',
                'requirements' => '5+ years of experience, PHP, Laravel, MySQL',
                'location' => 'New York, NY',
                'job_type' => 'full-time',
                'salary_range' => '80000-120000',
                'is_remote' => false,
                'required_skills' => [1, 2, 3]
            ]);

        $response->assertStatus(201);
        $this->assertEquals(1, $user->employer->jobListings()->count());
    }

    /**
     * Test job application workflow
     */
    public function test_job_application_workflow()
    {
        // Setup: Create student and employer with job
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);
        
        $employer = User::factory()->create(['role' => 'employer']);
        Employer::factory()->create(['user_id' => $employer->id]);
        $job = JobListing::factory()->create(['employer_id' => $employer->employer->id]);

        // Step 1: Student searches for jobs
        $response = $this->actingAs($student)
            ->getJson('/api/jobs/search?q=software&location=remote');

        $response->assertStatus(200);
        $this->assertNotEmpty($response->json('data'));

        // Step 2: Student views job details
        $response = $this->actingAs($student)
            ->getJson("/api/jobs/{$job->id}");

        $response->assertStatus(200);
        $this->assertEquals($job->title, $response->json('data.title'));

        // Step 3: Student applies for the job
        $response = $this->actingAs($student)
            ->postJson("/api/applications", [
                'job_listing_id' => $job->id,
                'cover_letter' => 'I am excited to apply for this position...',
                'resume_url' => 'https://example.com/resume.pdf'
            ]);

        $response->assertStatus(201);
        $this->assertEquals(1, $student->student->applications()->count());

        // Step 4: Student tracks application status
        $application = $student->student->applications()->first();
        $response = $this->actingAs($student)
            ->getJson("/api/applications/{$application->id}/tracking");

        $response->assertStatus(200);
        $this->assertArrayHasKey('status', $response->json('data'));
    }

    /**
     * Test AI job matching functionality
     */
    public function test_ai_job_matching()
    {
        // Setup: Create student with skills and jobs
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);
        
        $employer = User::factory()->create(['role' => 'employer']);
        Employer::factory()->create(['user_id' => $employer->id]);
        
        // Create skills and assign to student
        $skill1 = Skill::factory()->create(['name' => 'PHP']);
        $skill2 = Skill::factory()->create(['name' => 'Laravel']);
        
        $student->student->skills()->createMany([
            ['skill_id' => $skill1->id, 'proficiency_level' => 'intermediate'],
            ['skill_id' => $skill2->id, 'proficiency_level' => 'beginner']
        ]);

        // Create job listings with required skills
        $job1 = JobListing::factory()->create([
            'employer_id' => $employer->employer->id,
            'title' => 'PHP Developer',
            'required_skills' => json_encode([$skill1->id])
        ]);

        $job2 = JobListing::factory()->create([
            'employer_id' => $employer->employer->id,
            'title' => 'Laravel Developer',
            'required_skills' => json_encode([$skill1->id, $skill2->id])
        ]);

        // Test AI job recommendations
        $response = $this->actingAs($student)
            ->getJson('/api/ai/job-fit/recommendations');

        $response->assertStatus(200);
        $recommendations = $response->json('data');
        $this->assertNotEmpty($recommendations);

        // Test job fit score calculation
        $response = $this->actingAs($student)
            ->postJson('/api/ai/job-fit/calculate', [
                'job_listing_id' => $job1->id
            ]);

        $response->assertStatus(200);
        $this->assertArrayHasKey('fit_score', $response->json('data'));
    }

    /**
     * Test skill assessment workflow
     */
    public function test_skill_assessment_workflow()
    {
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);

        // Step 1: Get available assessments
        $response = $this->actingAs($student)
            ->getJson('/api/skill-assessment/available');

        $response->assertStatus(200);
        $assessments = $response->json('data');
        $this->assertNotEmpty($assessments);

        // Step 2: Start an assessment
        $assessment = $assessments[0];
        $response = $this->actingAs($student)
            ->postJson('/api/skill-assessment/start', [
                'skill_id' => $assessment['id']
            ]);

        $response->assertStatus(200);
        $this->assertArrayHasKey('session_id', $response->json('data'));

        // Step 3: Get assessment questions
        $response = $this->actingAs($student)
            ->getJson('/api/skill-assessment/questions');

        $response->assertStatus(200);
        $questions = $response->json('data');
        $this->assertNotEmpty($questions);

        // Step 4: Submit answers and complete assessment
        $answers = [];
        foreach ($questions as $question) {
            $answers[] = [
                'question_id' => $question['id'],
                'answer' => 'Sample answer',
                'time_taken' => 30
            ];
        }

        $response = $this->actingAs($student)
            ->postJson('/api/skill-assessment/complete', [
                'answers' => $answers
            ]);

        $response->assertStatus(200);
        $this->assertArrayHasKey('score', $response->json('data'));
    }

    /**
     * Test notification system
     */
    public function test_notification_system()
    {
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);

        // Step 1: Check unread notifications count
        $response = $this->actingAs($student)
            ->getJson('/api/notifications/unread-count');

        $response->assertStatus(200);
        $this->assertArrayHasKey('count', $response->json('data'));

        // Step 2: Get all notifications
        $response = $this->actingAs($student)
            ->getJson('/api/notifications');

        $response->assertStatus(200);
        $notifications = $response->json('data');
        $this->assertIsArray($notifications);

        // Step 3: Mark notification as read
        if (!empty($notifications)) {
            $notification = $notifications[0];
            $response = $this->actingAs($student)
                ->patchJson("/api/notifications/{$notification['id']}/read");

            $response->assertStatus(200);
        }
    }

    /**
     * Test chat functionality
     */
    public function test_chat_functionality()
    {
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);
        
        $employer = User::factory()->create(['role' => 'employer']);
        Employer::factory()->create(['user_id' => $employer->id]);

        // Step 1: Get conversations
        $response = $this->actingAs($student)
            ->getJson('/api/chat/conversations');

        $response->assertStatus(200);
        $conversations = $response->json('data');
        $this->assertIsArray($conversations);

        // Step 2: Send a message
        $response = $this->actingAs($student)
            ->postJson('/api/chat/send', [
                'recipient_id' => $employer->id,
                'message' => 'Hello, I am interested in your job posting.'
            ]);

        $response->assertStatus(200);
        $this->assertArrayHasKey('message_id', $response->json('data'));

        // Step 3: Get messages
        $response = $this->actingAs($student)
            ->getJson('/api/chat/messages?recipient_id=' . $employer->id);

        $response->assertStatus(200);
        $messages = $response->json('data');
        $this->assertNotEmpty($messages);
    }

    /**
     * Test calendar integration
     */
    public function test_calendar_integration()
    {
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);

        // Step 1: Get calendar events
        $response = $this->actingAs($student)
            ->getJson('/api/calendar/events');

        $response->assertStatus(200);
        $events = $response->json('data');
        $this->assertIsArray($events);

        // Step 2: Create a new event
        $response = $this->actingAs($student)
            ->postJson('/api/calendar/events', [
                'title' => 'Interview Preparation',
                'description' => 'Prepare for upcoming interview',
                'start_date' => now()->addDay()->toISOString(),
                'end_date' => now()->addDay()->addHour()->toISOString(),
                'type' => 'interview_prep'
            ]);

        $response->assertStatus(200);
        $this->assertArrayHasKey('event_id', $response->json('data'));

        // Step 3: Get upcoming events
        $response = $this->actingAs($student)
            ->getJson('/api/calendar/upcoming');

        $response->assertStatus(200);
        $upcomingEvents = $response->json('data');
        $this->assertIsArray($upcomingEvents);
    }

    /**
     * Test data export functionality
     */
    public function test_data_export()
    {
        $student = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $student->id]);

        // Step 1: Export profile data
        $response = $this->actingAs($student)
            ->getJson('/api/export/profile-data');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertArrayHasKey('user_data', $data);
        $this->assertArrayHasKey('profile_data', $data);

        // Step 2: Export activity logs
        $response = $this->actingAs($student)
            ->getJson('/api/export/activity-logs');

        $response->assertStatus(200);
        $logs = $response->json('data');
        $this->assertArrayHasKey('activity_logs', $logs);
    }

    /**
     * Test system health monitoring
     */
    public function test_system_health_monitoring()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Step 1: Check system health
        $response = $this->actingAs($admin)
            ->getJson('/api/system/health');

        $response->assertStatus(200);
        $health = $response->json('data');
        $this->assertArrayHasKey('database', $health);
        $this->assertArrayHasKey('cache', $health);

        // Step 2: Check performance metrics
        $response = $this->actingAs($admin)
            ->getJson('/api/system/performance');

        $response->assertStatus(200);
        $performance = $response->json('data');
        $this->assertArrayHasKey('memory_usage', $performance);
        $this->assertArrayHasKey('execution_time', $performance);
    }
}
