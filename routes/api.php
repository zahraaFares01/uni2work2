<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AIJobFitController,
    ChatController,
    CalendarController,
    DashboardController,
    NotificationController,
    SkillAssessmentController,
    JobMatchingController,
    ApplicationController,
    ApplicationTrackingController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Dashboard routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/analytics', [DashboardController::class, 'analytics']);
});

// Public routes (if any)
Route::get('/health', function () {
    return response()->json(['status' => 'healthy', 'timestamp' => now()]);
});

// Protected API routes
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    
    // ========================================
    // PHASE 11: ADVANCED FEATURES
    // ========================================
    
    // AI Integration Routes
    Route::prefix('ai')->group(function () {
        Route::post('/job-fit/calculate', [AIJobFitController::class, 'calculateJobFitScore']);
        Route::get('/job-fit/recommendations', [AIJobFitController::class, 'getAIJobRecommendations']);
        Route::post('/resume/analyze', [AIJobFitController::class, 'analyzeResume']);
        Route::get('/interview/preparation', [AIJobFitController::class, 'getInterviewPreparation']);
    });

    // Real-time Chat System Routes
    Route::prefix('chat')->group(function () {
        Route::get('/conversations', [ChatController::class, 'getConversations']);
        Route::get('/messages', [ChatController::class, 'getMessages']);
        Route::post('/send', [ChatController::class, 'sendMessage']);
        Route::post('/mark-read', [ChatController::class, 'markAsRead']);
        Route::get('/unread-count', [ChatController::class, 'getUnreadCount']);
        Route::get('/search', [ChatController::class, 'searchMessages']);
        Route::get('/stats', [ChatController::class, 'getChatStats']);
    });

    // Calendar Integration Routes
    Route::prefix('calendar')->group(function () {
        Route::get('/events', [CalendarController::class, 'getEvents']);
        Route::post('/events', [CalendarController::class, 'createEvent']);
        Route::put('/events/{eventId}', [CalendarController::class, 'updateEvent']);
        Route::delete('/events/{eventId}', [CalendarController::class, 'deleteEvent']);
        Route::get('/upcoming', [CalendarController::class, 'getUpcomingEvents']);
        Route::post('/interview/schedule', [CalendarController::class, 'scheduleInterview']);
        Route::get('/stats', [CalendarController::class, 'getCalendarStats']);
        Route::post('/export', [CalendarController::class, 'exportEvents']);
    });

    // Notification Center Routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/{notification}', [NotificationController::class, 'show']);
        Route::patch('/{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::delete('/{notification}', [NotificationController::class, 'destroy']);
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead']);
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount']);
        Route::get('/stats', [NotificationController::class, 'getNotificationStats']);
    });

    // Interactive Skill Assessment Routes
    Route::prefix('skill-assessment')->group(function () {
        Route::get('/available', [SkillAssessmentController::class, 'getAvailableAssessments']);
        Route::post('/start', [SkillAssessmentController::class, 'startAssessment']);
        Route::get('/questions', [SkillAssessmentController::class, 'getAssessmentQuestions']);
        Route::post('/submit-answer', [SkillAssessmentController::class, 'submitAnswer']);
        Route::post('/complete', [SkillAssessmentController::class, 'completeAssessment']);
        Route::get('/results', [SkillAssessmentController::class, 'getAssessmentResults']);
        Route::get('/detailed-result', [SkillAssessmentController::class, 'getDetailedResult']);
        Route::get('/recommendations', [SkillAssessmentController::class, 'getSkillRecommendations']);
    });

    // Job Matching Routes
    Route::prefix('job-matching')->group(function () {
        Route::get('/recommendations', [JobMatchingController::class, 'getJobRecommendations']);
        Route::get('/match-score', [JobMatchingController::class, 'getJobMatchScore']);
        Route::get('/market-demand', [JobMatchingController::class, 'getMarketDemandAnalysis']);
    });

    // Application Management Routes
    Route::prefix('applications')->group(function () {
        Route::get('/', [ApplicationController::class, 'index']);
        Route::post('/', [ApplicationController::class, 'store']);
        Route::get('/{application}', [ApplicationController::class, 'show']);
        Route::put('/{application}', [ApplicationController::class, 'update']);
        Route::delete('/{application}', [ApplicationController::class, 'destroy']);
        Route::post('/{application}/withdraw', [ApplicationController::class, 'withdraw']);
        Route::get('/{application}/tracking', [ApplicationTrackingController::class, 'getTrackingInfo']);
    });

    // ========================================
    // PHASE 12: OPTIMIZATION & SECURITY
    // ========================================
    
    // Performance Monitoring Routes
    Route::prefix('performance')->group(function () {
        Route::get('/cache-stats', function () {
            return response()->json([
                'cache_hits' => cache()->get('cache_hits', 0),
                'cache_misses' => cache()->get('cache_misses', 0),
                'cache_hit_rate' => calculateCacheHitRate()
            ]);
        });
        
        Route::get('/query-stats', function () {
            return response()->json([
                'slow_queries' => cache()->get('slow_queries', []),
                'query_count' => cache()->get('query_count', 0),
                'average_query_time' => cache()->get('average_query_time', 0)
            ]);
        });
    });

    // Security Audit Routes
    Route::prefix('security')->group(function () {
        Route::get('/audit-logs', function () {
            return response()->json([
                'recent_logs' => \App\Models\AuditLog::latest()->limit(50)->get(),
                'security_events' => \App\Models\AuditLog::where('event_type', 'security')->latest()->limit(20)->get()
            ]);
        });
        
        Route::get('/session-info', function (Request $request) {
            return response()->json([
                'session_id' => $request->session()->getId(),
                'last_activity' => $request->session()->get('last_activity'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        });
        
        Route::post('/validate-csrf', function (Request $request) {
            return response()->json([
                'valid' => $request->hasValidSignature(),
                'message' => 'CSRF token validated successfully'
            ]);
        });
    });

    // Data Export Routes
    Route::prefix('export')->group(function () {
        Route::get('/profile-data', function (Request $request) {
            $user = $request->user();
            return response()->json([
                'user_data' => $user->only(['id', 'name', 'email', 'created_at']),
                'profile_data' => $user->role === 'student' ? $user->student : $user->employer,
                'exported_at' => now()
            ]);
        });
        
        Route::get('/activity-logs', function (Request $request) {
            $user = $request->user();
            $logs = \App\Models\StudentActivityLog::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
                
            return response()->json([
                'activity_logs' => $logs,
                'exported_at' => now()
            ]);
        });
    });

    // System Health Routes
    Route::prefix('system')->group(function () {
        Route::get('/health', function () {
            return response()->json([
                'database' => $this->checkDatabaseConnection(),
                'cache' => $this->checkCacheConnection(),
                'queue' => $this->checkQueueConnection(),
                'storage' => $this->checkStorageConnection(),
                'uptime' => $this->getSystemUptime()
            ]);
        });
        
        Route::get('/performance', function () {
            return response()->json([
                'memory_usage' => memory_get_usage(true),
                'peak_memory' => memory_get_peak_usage(true),
                'execution_time' => microtime(true) - LARAVEL_START,
                'database_connections' => \DB::connection()->getPdo() ? 'connected' : 'disconnected'
            ]);
        });
    });

    // ========================================
    // ROLE-SPECIFIC ROUTES
    // ========================================
    
    // Student-specific routes
    Route::middleware(['role:student'])->prefix('student')->group(function () {
        Route::get('/dashboard', function (Request $request) {
            $user = $request->user();
            $student = $user->student;
            
            // Create student profile if it doesn't exist
            if (!$student) {
                $student = \App\Models\Student::create(['user_id' => $user->id]);
                $user->load('student');
                $student = $user->student;
            }
            
            return response()->json([
                'message' => 'Student dashboard data',
                'recent_applications' => $student->applications()->latest()->limit(5)->get(),
                'skill_recommendations' => $student->skills()->with('skill')->get(),
                'upcoming_interviews' => $student->interviews()->where('scheduled_at', '>', now())->get()
            ]);
        });
        
        Route::get('/profile-completeness', function (Request $request) {
            $user = $request->user();
            $student = $user->student;
            
            // Create student profile if it doesn't exist
            if (!$student) {
                $student = \App\Models\Student::create(['user_id' => $user->id]);
                $user->load('student');
                $student = $user->student;
            }
            
            // Simple completeness calculation
            $fields = ['phone', 'location', 'graduation_year', 'degree_type', 'major', 'university_id'];
            $completed = 0;
            foreach ($fields as $field) {
                if (!empty($student->$field)) $completed++;
            }
            $completeness = round(($completed / count($fields)) * 100);
            
            return response()->json(['completeness_percentage' => $completeness]);
        });
    });

    // Employer-specific routes
    Route::middleware(['role:employer'])->prefix('employer')->group(function () {
        Route::get('/dashboard', function (Request $request) {
            $user = $request->user();
            $employer = $user->employer;
            
            if (!$employer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employer profile not found. Please complete your employer registration.'
                ], 404);
            }
            
            return response()->json([
                'message' => 'Employer dashboard data',
                'active_jobs' => $employer->jobListings()->where('is_active', true)->count(),
                'recent_applications' => $employer->jobListings()->with('applications')->get(),
                'interview_schedule' => \App\Models\StudentInterview::where('employer_id', $employer->id)->get()
            ]);
        });
        
        Route::get('/analytics', function (Request $request) {
            $user = $request->user();
            $employer = $user->employer;
            
            if (!$employer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employer profile not found'
                ], 404);
            }
            
            return response()->json([
                'job_views' => $employer->jobListings()->sum('view_count'),
                'applications_received' => $employer->jobListings()->withCount('applications')->get()->sum('applications_count'),
                'hiring_rate' => calculateHiringRate($user->employer)
            ]);
        });
    });

    // Admin-specific routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/system-overview', function () {
            return response()->json([
                'total_users' => \App\Models\User::count(),
                'total_jobs' => \App\Models\JobListing::count(),
                'total_applications' => \App\Models\Application::count(),
                'system_health' => getSystemHealth()
            ]);
        });
        
        Route::get('/security-overview', function () {
            return response()->json([
                'recent_security_events' => \App\Models\AuditLog::where('event_type', 'security')->latest()->limit(10)->get(),
                'failed_login_attempts' => \App\Models\AuditLog::where('event_type', 'failed_login')->count(),
                'suspicious_activities' => getSuspiciousActivities()
            ]);
        });
    });
});

// Helper functions for system monitoring
function calculateCacheHitRate() {
    $hits = cache()->get('cache_hits', 0);
    $misses = cache()->get('cache_misses', 0);
    $total = $hits + $misses;
    
    return $total > 0 ? round(($hits / $total) * 100, 2) : 0;
}

function checkDatabaseConnection() {
    try {
        \DB::connection()->getPdo();
        return ['status' => 'connected', 'message' => 'Database connection successful'];
    } catch (\Exception $e) {
        return ['status' => 'disconnected', 'message' => $e->getMessage()];
    }
}

function checkCacheConnection() {
    try {
        cache()->put('health_check', 'ok', 1);
        $value = cache()->get('health_check');
        return ['status' => 'connected', 'message' => 'Cache connection successful'];
    } catch (\Exception $e) {
        return ['status' => 'disconnected', 'message' => $e->getMessage()];
    }
}

function checkQueueConnection() {
    try {
        \Queue::push(function () {
            // Test job
        });
        return ['status' => 'connected', 'message' => 'Queue connection successful'];
    } catch (\Exception $e) {
        return ['status' => 'disconnected', 'message' => $e->getMessage()];
    }
}

function checkStorageConnection() {
    try {
        \Storage::disk('local')->put('health_check.txt', 'ok');
        \Storage::disk('local')->delete('health_check.txt');
        return ['status' => 'connected', 'message' => 'Storage connection successful'];
    } catch (\Exception $e) {
        return ['status' => 'disconnected', 'message' => $e->getMessage()];
    }
}

function getSystemUptime() {
    return [
        'started_at' => config('app.started_at', now()),
        'uptime_seconds' => time() - strtotime(config('app.started_at', now())),
        'formatted_uptime' => gmdate('H:i:s', time() - strtotime(config('app.started_at', now())))
    ];
}

function calculateProfileCompleteness($student) {
    $fields = [
        'name', 'email', 'phone', 'major', 'university_id', 'graduation_year',
        'gpa', 'preferred_location', 'preferred_job_type'
    ];
    
    $completed = 0;
    foreach ($fields as $field) {
        if (!empty($student->$field)) {
            $completed++;
        }
    }
    
    return round(($completed / count($fields)) * 100, 2);
}

function calculateHiringRate($employer) {
    $totalApplications = $employer->jobListings()->with('applications')->get()->sum(function ($job) {
        return $job->applications->count();
    });
    
    $hiredApplications = $employer->jobListings()->with('applications')->get()->sum(function ($job) {
        return $job->applications->where('status', 'hired')->count();
    });
    
    return $totalApplications > 0 ? round(($hiredApplications / $totalApplications) * 100, 2) : 0;
}

function getSystemHealth() {
    return [
        'database' => checkDatabaseConnection(),
        'cache' => checkCacheConnection(),
        'queue' => checkQueueConnection(),
        'storage' => checkStorageConnection(),
        'memory_usage' => memory_get_usage(true),
        'peak_memory' => memory_get_peak_usage(true)
    ];
}

function getSuspiciousActivities() {
    return \App\Models\AuditLog::where('event_type', 'suspicious')
        ->orWhere('event_type', 'failed_login')
        ->latest()
        ->limit(20)
        ->get();
} 