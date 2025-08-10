<?php

namespace Tests\Security;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Hash, DB, Log};
use App\Models\{User, Student, Employer, JobListing, Application};
use Illuminate\Http\Request;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test SQL injection vulnerabilities
     */
    public function test_sql_injection_prevention()
    {
        $user = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $user->id]);

        // Test malicious SQL injection attempts
        $maliciousInputs = [
            "'; DROP TABLE users; --",
            "' OR '1'='1",
            "' UNION SELECT * FROM users --",
            "'; INSERT INTO users (name, email) VALUES ('hacker', 'hacker@evil.com'); --"
        ];

        foreach ($maliciousInputs as $input) {
            $response = $this->actingAs($user)
                ->getJson("/api/jobs/search?q={$input}");

            // Should not cause database errors
            $response->assertStatus(200);
            
            // Check that no unauthorized data is returned
            $this->assertNotContains('hacker@evil.com', $response->getContent());
        }
    }

    /**
     * Test XSS prevention
     */
    public function test_xss_prevention()
    {
        $user = User::factory()->create(['role' => 'student']);
        Student::factory()->create(['user_id' => $user->id]);

        $xssPayloads = [
            '<script>alert("XSS")</script>',
            '<img src="x" onerror="alert(\'XSS\')">',
            'javascript:alert("XSS")',
            '<svg onload="alert(\'XSS\')">',
            '"><script>alert("XSS")</script>'
        ];

        foreach ($xssPayloads as $payload) {
            $response = $this->actingAs($user)
                ->postJson('/api/student/profile/update', [
                    'name' => $payload,
                    'bio' => $payload
                ]);

            // Should not contain raw script tags
            $this->assertStringNotContainsString('<script>', $response->getContent());
            $this->assertStringNotContainsString('javascript:', $response->getContent());
        }
    }

    /**
     * Test CSRF protection
     */
    public function test_csrf_protection()
    {
        $user = User::factory()->create(['role' => 'student']);

        // Test without CSRF token
        $response = $this->actingAs($user)
            ->postJson('/api/student/profile/update', [
                'name' => 'Test User'
            ]);

        // Should be protected by CSRF middleware
        $response->assertStatus(419);
    }

    /**
     * Test authentication bypass attempts
     */
    public function test_authentication_bypass_prevention()
    {
        // Test accessing protected routes without authentication
        $protectedRoutes = [
            '/api/student/dashboard',
            '/api/employer/dashboard',
            '/api/admin/system-overview',
            '/api/applications',
            '/api/notifications'
        ];

        foreach ($protectedRoutes as $route) {
            $response = $this->getJson($route);
            $response->assertStatus(401);
        }
    }

    /**
     * Test authorization bypass attempts
     */
    public function test_authorization_bypass_prevention()
    {
        $student = User::factory()->create(['role' => 'student']);
        $employer = User::factory()->create(['role' => 'employer']);
        $admin = User::factory()->create(['role' => 'admin']);

        // Test student accessing employer routes
        $response = $this->actingAs($student)
            ->getJson('/api/employer/dashboard');
        $response->assertStatus(403);

        // Test employer accessing admin routes
        $response = $this->actingAs($employer)
            ->getJson('/api/admin/system-overview');
        $response->assertStatus(403);

        // Test student accessing other student's data
        $otherStudent = User::factory()->create(['role' => 'student']);
        $response = $this->actingAs($student)
            ->getJson("/api/student/{$otherStudent->id}/profile");
        $response->assertStatus(403);
    }

    /**
     * Test rate limiting
     */
    public function test_rate_limiting()
    {
        $user = User::factory()->create();

        // Test login rate limiting
        for ($i = 0; $i < 10; $i++) {
            $response = $this->postJson('/api/auth/login', [
                'email' => $user->email,
                'password' => 'wrong_password'
            ]);
        }

        // Should be rate limited after multiple failed attempts
        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'wrong_password'
        ]);
        $response->assertStatus(429);
    }

    /**
     * Test file upload security
     */
    public function test_file_upload_security()
    {
        $user = User::factory()->create(['role' => 'student']);

        // Test malicious file uploads
        $maliciousFiles = [
            'test.php' => '<?php echo "hacked"; ?>',
            'test.php.jpg' => '<?php system($_GET["cmd"]); ?>',
            'test.exe' => 'malicious_executable_content',
            'test.sh' => '#!/bin/bash\nrm -rf /',
            'test.js' => '<script>alert("XSS")</script>'
        ];

        foreach ($maliciousFiles as $filename => $content) {
            $file = $this->createTestFile($filename, $content);
            
            $response = $this->actingAs($user)
                ->postJson('/api/student/profile/upload-resume', [
                    'resume' => $file
                ]);

            // Should reject malicious files
            $response->assertStatus(422);
        }
    }

    /**
     * Test sensitive data exposure
     */
    public function test_sensitive_data_exposure()
    {
        $user = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($user)
            ->getJson('/api/student/profile');

        $data = $response->json();

        // Should not expose sensitive information
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('password_hash', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
        $this->assertArrayNotHasKey('email_verified_at', $data);
    }

    /**
     * Test session security
     */
    public function test_session_security()
    {
        $user = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($user)
            ->getJson('/api/student/dashboard');

        // Check security headers
        $this->assertTrue($response->headers->has('X-Frame-Options'));
        $this->assertTrue($response->headers->has('X-Content-Type-Options'));
        $this->assertTrue($response->headers->has('X-XSS-Protection'));
        $this->assertTrue($response->headers->has('Strict-Transport-Security'));
    }

    /**
     * Test input validation
     */
    public function test_input_validation()
    {
        $user = User::factory()->create(['role' => 'student']);

        // Test invalid email formats
        $response = $this->actingAs($user)
            ->postJson('/api/student/profile/update', [
                'email' => 'invalid-email'
            ]);
        $response->assertStatus(422);

        // Test invalid phone numbers
        $response = $this->actingAs($user)
            ->postJson('/api/student/profile/update', [
                'phone' => 'not-a-phone'
            ]);
        $response->assertStatus(422);

        // Test oversized inputs
        $response = $this->actingAs($user)
            ->postJson('/api/student/profile/update', [
                'bio' => str_repeat('A', 10000) // Too long
            ]);
        $response->assertStatus(422);
    }

    /**
     * Test directory traversal prevention
     */
    public function test_directory_traversal_prevention()
    {
        $user = User::factory()->create(['role' => 'student']);

        $traversalAttempts = [
            '../../../etc/passwd',
            '..\\..\\..\\windows\\system32\\config\\sam',
            '....//....//....//etc/passwd',
            '%2e%2e%2f%2e%2e%2f%2e%2e%2fetc%2fpasswd'
        ];

        foreach ($traversalAttempts as $path) {
            $response = $this->actingAs($user)
                ->getJson("/api/files/{$path}");
            
            // Should not allow directory traversal
            $response->assertStatus(404);
        }
    }

    /**
     * Test command injection prevention
     */
    public function test_command_injection_prevention()
    {
        $user = User::factory()->create(['role' => 'student']);

        $commandInjectionAttempts = [
            '; rm -rf /',
            '| cat /etc/passwd',
            '&& whoami',
            '$(id)',
            '`ls -la`'
        ];

        foreach ($commandInjectionAttempts as $payload) {
            $response = $this->actingAs($user)
                ->postJson('/api/student/profile/update', [
                    'name' => $payload
                ]);

            // Should not execute commands
            $response->assertStatus(422);
        }
    }

    /**
     * Test password security
     */
    public function test_password_security()
    {
        // Test weak passwords
        $weakPasswords = [
            '123456',
            'password',
            'qwerty',
            'abc123',
            'password123'
        ];

        foreach ($weakPasswords as $password) {
            $response = $this->postJson('/api/auth/register', [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => $password,
                'password_confirmation' => $password,
                'role' => 'student'
            ]);

            // Should reject weak passwords
            $response->assertStatus(422);
        }
    }

    /**
     * Test API endpoint enumeration
     */
    public function test_api_endpoint_enumeration_prevention()
    {
        $commonEndpoints = [
            '/api/admin',
            '/api/admin/users',
            '/api/admin/settings',
            '/api/admin/logs',
            '/api/internal',
            '/api/debug',
            '/api/test'
        ];

        foreach ($commonEndpoints as $endpoint) {
            $response = $this->getJson($endpoint);
            
            // Should not reveal endpoint existence
            $response->assertStatus(404);
        }
    }

    /**
     * Create a test file for security testing
     */
    private function createTestFile(string $filename, string $content): \Illuminate\Http\UploadedFile
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'security_test');
        file_put_contents($tempFile, $content);

        return new \Illuminate\Http\UploadedFile(
            $tempFile,
            $filename,
            'application/octet-stream',
            null,
            true
        );
    }
}
