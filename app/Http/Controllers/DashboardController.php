<?php

namespace App\Http\Controllers;

use App\Models\{User, Student, Employer, JobListing, Application, Skill, University, Notification};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, DB};

class DashboardController extends Controller
{
    /**
     * Get dashboard data for the authenticated user
     */
    public function index(): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $dashboardData = [];

            switch ($user->role) {
                case 'student':
                    $dashboardData = $this->getStudentDashboard($user);
                    break;
                case 'employer':
                    $dashboardData = $this->getEmployerDashboard($user);
                    break;
                case 'university_admin':
                    $dashboardData = $this->getUniversityAdminDashboard($user);
                    break;
                case 'platform_admin':
                    $dashboardData = $this->getPlatformAdminDashboard($user);
                    break;
                default:
                    $dashboardData = $this->getGeneralDashboard($user);
            }

            return response()->json([
                'success' => true,
                'data' => $dashboardData,
                'message' => 'Dashboard data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get student dashboard data
     */
    private function getStudentDashboard($user): array
    {
        $student = $user->student;
        
        // If user has student role but no student profile, create one
        if (!$student && $user->role === 'student') {
            $student = Student::create([
                'user_id' => $user->id,
                'phone' => null,
                'location' => null,
                'graduation_year' => null,
                'degree_type' => null,
                'major' => null,
                'gpa' => null,
                'bio' => null,
                'profile_picture' => null,
                'resume_url' => null,
                'linkedin_url' => null,
                'social_links' => null,
                'university_id' => null
            ]);
            
            // Refresh the relationship
            $user->load('student');
            $student = $user->student;
        }
        
        if (!$student) {
            return ['error' => 'Student profile not found'];
        }

        return [
            'profile_summary' => [
                'name' => $user->name,
                'email' => $user->email,
                'university' => $student->university->name ?? 'Not set',
                'major' => $student->major ?? 'Not set',
                'graduation_year' => $student->graduation_year ?? 'Not set',
                'gpa' => $student->gpa ?? 'Not set',
                'profile_complete' => $this->calculateProfileCompleteness($student)
            ],
            'applications' => [
                'total' => $student->applications()->count(),
                'pending' => $student->applications()->where('status', 'pending')->count(),
                'reviewing' => $student->applications()->where('status', 'reviewing')->count(),
                'shortlisted' => $student->applications()->where('status', 'shortlisted')->count(),
                'accepted' => $student->applications()->where('status', 'accepted')->count(),
                'rejected' => $student->applications()->where('status', 'rejected')->count()
            ],
            'skills' => [
                'total_skills' => $student->skills()->count(),
                'verified_skills' => $student->skills()->wherePivot('verified', true)->count(),
                'skill_categories' => $student->skills()->select('category', DB::raw('count(*) as count'))
                    ->groupBy('category')
                    ->get()
            ],
            'recent_applications' => $student->applications()
                ->with(['jobListing.employer'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            'recommended_jobs' => $this->getRecommendedJobs($student),
            'skill_gaps' => $this->getSkillGaps($student),
            'notifications' => [
                'unread_count' => Notification::where('user_id', $user->id)->whereNull('read_at')->count(),
                'recent_notifications' => Notification::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
            ]
        ];
    }

    /**
     * Get employer dashboard data
     */
    private function getEmployerDashboard($user): array
    {
        $employer = $user->employer;
        
        if (!$employer) {
            return ['error' => 'Employer profile not found'];
        }

        return [
            'company_summary' => [
                'company_name' => $employer->company_name,
                'industry' => $employer->industry,
                'company_size' => $employer->company_size,
                'is_verified' => $employer->is_verified
            ],
            'job_listings' => [
                'total' => $employer->jobListings()->count(),
                'active' => $employer->jobListings()->where('status', 'active')->count(),
                'draft' => $employer->jobListings()->where('status', 'draft')->count(),
                'closed' => $employer->jobListings()->where('status', 'closed')->count()
            ],
            'applications' => [
                'total_applications' => $employer->jobListings()->withCount('applications')->get()->sum('applications_count'),
                'pending_applications' => $employer->jobListings()->withCount(['applications' => function ($q) {
                    $q->where('status', 'pending');
                }])->get()->sum('applications_count'),
                'recent_applications' => $employer->jobListings()->with(['applications.student.user'])
                    ->whereHas('applications', function ($q) {
                        $q->where('created_at', '>=', now()->subDays(7));
                    })
                    ->limit(5)
                    ->get()
            ],
            'talent_pools' => [
                'total_pools' => $employer->talentPools()->count(),
                'total_candidates' => $employer->talentPools()->withCount('students')->get()->sum('students_count')
            ],
            'subscription' => [
                'status' => $employer->subscription ? $employer->subscription->status : 'none',
                'package' => $employer->subscription ? $employer->subscription->package->name : 'No package'
            ],
            'recent_activity' => $this->getEmployerRecentActivity($employer),
            'notifications' => [
                'unread_count' => Notification::where('user_id', $user->id)->whereNull('read_at')->count(),
                'recent_notifications' => Notification::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
            ]
        ];
    }

    /**
     * Get university admin dashboard data
     */
    private function getUniversityAdminDashboard($user): array
    {
        $universityAdmin = $user->universityAdmin;
        
        if (!$universityAdmin) {
            return ['error' => 'University admin profile not found'];
        }

        $university = $universityAdmin->university;

        return [
            'university_summary' => [
                'name' => $university->name,
                'location' => $university->location,
                'type' => $university->type
            ],
            'students' => [
                'total_students' => $university->students()->count(),
                'active_students' => $university->students()->whereHas('user', function ($q) {
                    $q->where('status', 'active');
                })->count(),
                'graduated_students' => $university->students()->where('graduation_year', '<=', date('Y'))->count(),
                'employment_rate' => $this->calculateEmploymentRate($university)
            ],
            'applications' => [
                'total_applications' => $university->students()->withCount('applications')->get()->sum('applications_count'),
                'accepted_applications' => $university->students()->withCount(['applications' => function ($q) {
                    $q->where('status', 'accepted');
                }])->get()->sum('applications_count')
            ],
            'skills_analysis' => [
                'top_skills' => $university->students()->with(['skills' => function ($q) {
                    $q->orderBy('demand_level', 'desc');
                }])->get()->pluck('skills')->flatten()->unique('id')->take(10),
                'skill_gaps' => $this->getUniversitySkillGaps($university)
            ],
            'reports' => [
                'total_reports' => $university->reports()->count(),
                'recent_reports' => $university->reports()->orderBy('generated_at', 'desc')->limit(5)->get()
            ],
            'notifications' => [
                'unread_count' => Notification::where('user_id', $user->id)->whereNull('read_at')->count(),
                'recent_notifications' => Notification::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
            ]
        ];
    }

    /**
     * Get platform admin dashboard data
     */
    private function getPlatformAdminDashboard($user): array
    {
        return [
            'platform_overview' => [
                'total_users' => User::count(),
                'total_students' => Student::count(),
                'total_employers' => Employer::count(),
                'total_universities' => University::count(),
                'total_job_listings' => JobListing::count(),
                'total_applications' => Application::count()
            ],
            'user_activity' => [
                'new_users_this_month' => User::whereMonth('created_at', now()->month)->count(),
                'active_users' => User::where('status', 'active')->count(),
                'verified_employers' => Employer::where('is_verified', true)->count()
            ],
            'job_market' => [
                'active_jobs' => JobListing::where('status', 'active')->count(),
                'jobs_this_month' => JobListing::whereMonth('created_at', now()->month)->count(),
                'applications_this_month' => Application::whereMonth('created_at', now()->month)->count()
            ],
            'skills_trends' => [
                'total_skills' => Skill::count(),
                'most_demanded_skills' => Skill::withCount('jobListings')
                    ->orderBy('job_listings_count', 'desc')
                    ->limit(10)
                    ->get()
            ],
            'system_health' => [
                'pending_notifications' => Notification::whereNull('read_at')->count(),
                'recent_errors' => 0, // This would be implemented with error logging
                'system_status' => 'healthy'
            ],
            'recent_activity' => $this->getPlatformRecentActivity()
        ];
    }

    /**
     * Get general dashboard data
     */
    private function getGeneralDashboard($user): array
    {
        return [
            'user_info' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status
            ],
            'notifications' => [
                'unread_count' => Notification::where('user_id', $user->id)->whereNull('read_at')->count(),
                'recent_notifications' => Notification::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
            ]
        ];
    }

    /**
     * Get recommended jobs for a student
     */
    private function getRecommendedJobs($student): array
    {
        $studentSkills = $student->skills()->pluck('skills.id');
        
        return JobListing::with(['employer.user', 'requiredSkills.skill'])
            ->where('status', 'active')
            ->whereHas('requiredSkills', function ($q) use ($studentSkills) {
                $q->whereIn('skill_id', $studentSkills);
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }

    /**
     * Get skill gaps for a student
     */
    private function getSkillGaps($student): array
    {
        $studentSkills = $student->skills()->pluck('skills.id');
        
        return Skill::whereNotIn('id', $studentSkills)
            ->where('demand_level', 'in', ['high', 'critical'])
            ->orderBy('demand_level', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }

    /**
     * Get employer recent activity
     */
    private function getEmployerRecentActivity($employer): array
    {
        return [
            'recent_job_listings' => $employer->jobListings()
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get(),
            'recent_applications' => $employer->jobListings()
                ->with(['applications.student.user'])
                ->whereHas('applications', function ($q) {
                    $q->where('created_at', '>=', now()->subDays(7));
                })
                ->limit(3)
                ->get()
        ];
    }

    /**
     * Calculate employment rate for a university
     */
    private function calculateEmploymentRate($university): float
    {
        $totalStudents = $university->students()->count();
        $employedStudents = $university->students()->whereHas('applications', function ($q) {
            $q->where('status', 'accepted');
        })->count();

        return $totalStudents > 0 ? round(($employedStudents / $totalStudents) * 100, 2) : 0;
    }

    /**
     * Get university skill gaps
     */
    private function getUniversitySkillGaps($university): array
    {
        $universitySkills = $university->students()->with('skills')->get()
            ->pluck('skills')
            ->flatten()
            ->pluck('id')
            ->unique();

        return Skill::whereNotIn('id', $universitySkills)
            ->where('demand_level', 'in', ['high', 'critical'])
            ->orderBy('demand_level', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }

    /**
     * Get platform recent activity
     */
    private function getPlatformRecentActivity(): array
    {
        return [
            'recent_users' => User::orderBy('created_at', 'desc')->limit(5)->get(),
            'recent_jobs' => JobListing::with('employer.user')->orderBy('created_at', 'desc')->limit(5)->get(),
            'recent_applications' => Application::with(['student.user', 'jobListing.employer.user'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
        ];
    }

    /**
     * Get analytics data
     */
    public function analytics(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $period = $request->get('period', 'month');
            $analytics = [];

            switch ($user->role) {
                case 'student':
                    $analytics = $this->getStudentAnalytics($user, $period);
                    break;
                case 'employer':
                    $analytics = $this->getEmployerAnalytics($user, $period);
                    break;
                case 'university_admin':
                    $analytics = $this->getUniversityAdminAnalytics($user, $period);
                    break;
                case 'platform_admin':
                    $analytics = $this->getPlatformAdminAnalytics($period);
                    break;
            }

            return response()->json([
                'success' => true,
                'data' => $analytics,
                'message' => 'Analytics data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve analytics data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get student analytics
     */
    private function getStudentAnalytics($user, $period): array
    {
        $student = $user->student;
        
        if (!$student) {
            return [];
        }

        $dateRange = $this->getDateRange($period);

        return [
            'applications_over_time' => $student->applications()
                ->whereBetween('created_at', $dateRange)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'application_status_distribution' => $student->applications()
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            'skills_progress' => $student->skills()
                ->selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->get()
        ];
    }

    /**
     * Get employer analytics
     */
    private function getEmployerAnalytics($user, $period): array
    {
        $employer = $user->employer;
        
        if (!$employer) {
            return [];
        }

        $dateRange = $this->getDateRange($period);

        return [
            'job_listings_over_time' => $employer->jobListings()
                ->whereBetween('created_at', $dateRange)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'applications_over_time' => $employer->jobListings()
                ->withCount(['applications' => function ($q) use ($dateRange) {
                    $q->whereBetween('created_at', $dateRange);
                }])
                ->get()
                ->pluck('applications_count', 'title'),
            'application_status_distribution' => $employer->jobListings()
                ->with(['applications' => function ($q) {
                    $q->selectRaw('job_listing_id, status, COUNT(*) as count')
                      ->groupBy('job_listing_id', 'status');
                }])
                ->get()
        ];
    }

    /**
     * Get university admin analytics
     */
    private function getUniversityAdminAnalytics($user, $period): array
    {
        $universityAdmin = $user->universityAdmin;
        
        if (!$universityAdmin) {
            return [];
        }

        $university = $universityAdmin->university;
        $dateRange = $this->getDateRange($period);

        return [
            'student_enrollment_over_time' => $university->students()
                ->whereBetween('created_at', $dateRange)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'employment_rate_over_time' => $university->students()
                ->withCount(['applications' => function ($q) {
                    $q->where('status', 'accepted');
                }])
                ->get()
                ->groupBy(function ($student) {
                    return $student->graduation_year;
                })
                ->map(function ($students) {
                    $total = $students->count();
                    $employed = $students->sum('applications_count');
                    return $total > 0 ? round(($employed / $total) * 100, 2) : 0;
                })
        ];
    }

    /**
     * Get platform admin analytics
     */
    private function getPlatformAdminAnalytics($period): array
    {
        $dateRange = $this->getDateRange($period);

        return [
            'user_registration_over_time' => User::whereBetween('created_at', $dateRange)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'job_listings_over_time' => JobListing::whereBetween('created_at', $dateRange)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'applications_over_time' => Application::whereBetween('created_at', $dateRange)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'user_roles_distribution' => User::selectRaw('role, COUNT(*) as count')
                ->groupBy('role')
                ->get()
        ];
    }

    /**
     * Get date range based on period
     */
    private function getDateRange($period): array
    {
        switch ($period) {
            case 'week':
                return [now()->subWeek(), now()];
            case 'month':
                return [now()->subMonth(), now()];
            case 'quarter':
                return [now()->subQuarter(), now()];
            case 'year':
                return [now()->subYear(), now()];
            default:
                return [now()->subMonth(), now()];
        }
    }

    /**
     * Calculate profile completeness percentage for a student
     */
    private function calculateProfileCompleteness($student): int
    {
        $fields = [
            'phone',
            'location', 
            'graduation_year',
            'degree_type',
            'major',
            'gpa',
            'bio',
            'university_id'
        ];
        
        $completedFields = 0;
        $totalFields = count($fields);
        
        foreach ($fields as $field) {
            if (!empty($student->$field)) {
                $completedFields++;
            }
        }
        
        // Add bonus points for having skills and profile picture
        if ($student->skills()->count() > 0) {
            $completedFields += 0.5;
            $totalFields += 0.5;
        }
        
        if (!empty($student->profile_picture)) {
            $completedFields += 0.5;
            $totalFields += 0.5;
        }
        
        return $totalFields > 0 ? round(($completedFields / $totalFields) * 100) : 0;
    }
} 