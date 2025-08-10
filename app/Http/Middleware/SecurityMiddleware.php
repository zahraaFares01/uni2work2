<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SecurityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. CSRF Protection
        $this->validateCSRF($request);

        // 2. Input Sanitization
        $this->sanitizeInput($request);

        // 3. Rate Limiting
        $this->checkRateLimit($request);

        // 4. Security Headers
        $response = $next($request);
        $this->addSecurityHeaders($response);

        // 5. Audit Logging
        $this->logSecurityEvent($request);

        return $response;
    }

    /**
     * Validate CSRF token
     */
    private function validateCSRF(Request $request): void
    {
        // Skip CSRF validation for API routes
        if ($request->is('api/*')) {
            return;
        }

        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('DELETE')) {
            if (!$request->hasValidSignature() && !$request->hasHeader('X-CSRF-TOKEN')) {
                Log::warning('CSRF validation failed', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url' => $request->fullUrl(),
                    'method' => $request->method()
                ]);

                abort(419, 'CSRF token mismatch.');
            }
        }
    }

    /**
     * Sanitize input data
     */
    private function sanitizeInput(Request $request): void
    {
        $input = $request->all();

        // Sanitize string inputs
        $sanitized = $this->recursiveSanitize($input);

        // Replace request input with sanitized data
        $request->replace($sanitized);
    }

    /**
     * Recursively sanitize array data
     */
    private function recursiveSanitize(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = $this->recursiveSanitize($value);
            } else {
                $sanitized[$key] = $this->sanitizeValue($value);
            }
        }

        return $sanitized;
    }

    /**
     * Sanitize individual value
     */
    private function sanitizeValue($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        // Remove potentially dangerous characters
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        
        // Remove null bytes
        $value = str_replace("\0", '', $value);
        
        // Remove control characters
        $value = preg_replace('/[\x00-\x1F\x7F]/', '', $value);

        return $value;
    }

    /**
     * Check rate limiting
     */
    private function checkRateLimit(Request $request): void
    {
        $key = $this->resolveRequestSignature($request);
        $maxAttempts = $this->getMaxAttempts($request);

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            Log::warning('Rate limit exceeded', [
                'ip' => $request->ip(),
                'key' => $key,
                'max_attempts' => $maxAttempts
            ]);

            abort(429, 'Too many requests.');
        }

        RateLimiter::hit($key, $this->getDecayMinutes($request));
    }

    /**
     * Resolve request signature for rate limiting
     */
    private function resolveRequestSignature(Request $request): string
    {
        $user = $request->user();
        $ip = $request->ip();

        if ($user) {
            return sha1($user->id . '|' . $ip . '|' . $request->route()?->uri());
        }

        return sha1($ip . '|' . $request->route()?->uri());
    }

    /**
     * Get max attempts based on request type
     */
    private function getMaxAttempts(Request $request): int
    {
        $route = $request->route()?->uri();

        // Different limits for different endpoints
        if (str_contains($route, 'auth')) {
            return 5; // Login attempts
        } elseif (str_contains($route, 'api')) {
            return 60; // API requests
        } elseif (str_contains($route, 'upload')) {
            return 10; // File uploads
        }

        return 30; // Default
    }

    /**
     * Get decay minutes for rate limiting
     */
    private function getDecayMinutes(Request $request): int
    {
        $route = $request->route()?->uri();

        if (str_contains($route, 'auth')) {
            return 15; // 15 minutes for auth
        }

        return 1; // 1 minute for others
    }

    /**
     * Add security headers to response
     */
    private function addSecurityHeaders($response): void
    {
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy', $this->getCSPPolicy());
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
    }

    /**
     * Get Content Security Policy
     */
    private function getCSPPolicy(): string
    {
        return "default-src 'self'; " .
               "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net; " .
               "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
               "font-src 'self' https://fonts.gstatic.com; " .
               "img-src 'self' data: https:; " .
               "connect-src 'self' https://api.example.com; " .
               "frame-ancestors 'none';";
    }

    /**
     * Log security events
     */
    private function logSecurityEvent(Request $request): void
    {
        $user = $request->user();
        $logData = [
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'user_id' => $user?->id,
            'timestamp' => now(),
            'request_size' => $request->header('Content-Length', 0),
            'referer' => $request->header('Referer'),
            'session_id' => $request->session()->getId()
        ];

        // Log to audit log if user is authenticated
        if ($user) {
            \App\Models\AuditLog::create([
                'user_id' => $user->id,
                'event_type' => 'api_request',
                'description' => "API request to {$request->method()} {$request->path()}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => json_encode($logData)
            ]);
        }

        // Cache request for analytics
        $this->cacheRequestAnalytics($logData);
    }

    /**
     * Cache request analytics
     */
    private function cacheRequestAnalytics(array $logData): void
    {
        $key = 'request_analytics_' . date('Y-m-d');
        $analytics = Cache::get($key, []);

        $analytics[] = $logData;

        // Keep only last 1000 requests per day
        if (count($analytics) > 1000) {
            $analytics = array_slice($analytics, -1000);
        }

        Cache::put($key, $analytics, 86400); // 24 hours
    }
} 