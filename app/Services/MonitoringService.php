<?php

namespace App\Services;

use Illuminate\Support\Facades\{Log, Cache, DB};
use App\Models\{AuditLog, User, Application};
use Carbon\Carbon;

class MonitoringService
{
    public function checkSystemHealth(): array
    {
        return [
            'database' => $this->checkDatabaseHealth(),
            'cache' => $this->checkCacheHealth(),
            'memory' => $this->checkMemoryUsage(),
            'uptime' => $this->getSystemUptime(),
            'last_check' => now()->toISOString()
        ];
    }

    private function checkDatabaseHealth(): array
    {
        try {
            $startTime = microtime(true);
            DB::connection()->getPdo();
            $responseTime = (microtime(true) - $startTime) * 1000;

            return [
                'status' => 'healthy',
                'response_time' => round($responseTime, 2),
                'last_check' => now()->toISOString()
            ];
        } catch (\Exception $e) {
            $this->sendAlert('database_error', 'Database connection failed: ' . $e->getMessage());
            
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'last_check' => now()->toISOString()
            ];
        }
    }

    private function checkCacheHealth(): array
    {
        try {
            $startTime = microtime(true);
            Cache::put('health_check', 'ok', 1);
            $value = Cache::get('health_check');
            $responseTime = (microtime(true) - $startTime) * 1000;

            return [
                'status' => 'healthy',
                'response_time' => round($responseTime, 2),
                'last_check' => now()->toISOString()
            ];
        } catch (\Exception $e) {
            $this->sendAlert('cache_error', 'Cache connection failed: ' . $e->getMessage());
            
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'last_check' => now()->toISOString()
            ];
        }
    }

    private function checkMemoryUsage(): array
    {
        $currentMemory = memory_get_usage(true);
        $peakMemory = memory_get_peak_usage(true);
        $memoryLimit = ini_get('memory_limit');

        return [
            'current_memory' => $this->formatBytes($currentMemory),
            'peak_memory' => $this->formatBytes($peakMemory),
            'memory_limit' => $memoryLimit,
            'status' => 'healthy'
        ];
    }

    private function getSystemUptime(): array
    {
        $startTime = config('app.started_at', now());
        $uptimeSeconds = time() - $startTime->timestamp;

        return [
            'started_at' => $startTime->toISOString(),
            'uptime_seconds' => $uptimeSeconds,
            'formatted_uptime' => gmdate('H:i:s', $uptimeSeconds)
        ];
    }

    public function getSecurityMetrics(): array
    {
        $last24Hours = now()->subDay();

        return [
            'failed_logins' => $this->getFailedLogins($last24Hours),
            'suspicious_activities' => $this->getSuspiciousActivities($last24Hours),
            'security_events' => $this->getSecurityEvents($last24Hours)
        ];
    }

    public function getBusinessMetrics(): array
    {
        $last30Days = now()->subDays(30);

        return [
            'active_users' => $this->getActiveUsers($last30Days),
            'new_registrations' => $this->getNewRegistrations($last30Days),
            'job_applications' => $this->getJobApplications($last30Days)
        ];
    }

    public function sendAlert(string $type, string $message): void
    {
        $alert = [
            'type' => $type,
            'message' => $message,
            'timestamp' => now()->toISOString(),
            'severity' => $this->getAlertSeverity($type)
        ];

        Log::error("System Alert: {$type}", $alert);

        $alerts = Cache::get('system_alerts', []);
        $alerts[] = $alert;
        
        if (count($alerts) > 100) {
            $alerts = array_slice($alerts, -100);
        }
        
        Cache::put('system_alerts', $alerts, 86400);
    }

    private function getAlertSeverity(string $type): string
    {
        return [
            'database_error' => 'critical',
            'cache_error' => 'high',
            'security_breach' => 'critical'
        ][$type] ?? 'low';
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    private function getFailedLogins(Carbon $since): int
    {
        return AuditLog::where('event_type', 'failed_login')
            ->where('created_at', '>=', $since)
            ->count();
    }

    private function getSuspiciousActivities(Carbon $since): int
    {
        return AuditLog::where('event_type', 'suspicious')
            ->where('created_at', '>=', $since)
            ->count();
    }

    private function getSecurityEvents(Carbon $since): int
    {
        return AuditLog::where('event_type', 'security')
            ->where('created_at', '>=', $since)
            ->count();
    }

    private function getActiveUsers(Carbon $since): int
    {
        return User::where('last_login_at', '>=', $since)->count();
    }

    private function getNewRegistrations(Carbon $since): int
    {
        return User::where('created_at', '>=', $since)->count();
    }

    private function getJobApplications(Carbon $since): int
    {
        return Application::where('created_at', '>=', $since)->count();
    }
}
