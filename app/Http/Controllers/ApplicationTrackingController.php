<?php

namespace App\Http\Controllers;

use App\Models\{Application, Student, JobListing, Notification};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Validator, Cache};

class ApplicationTrackingController extends Controller
{
    /**
     * Get tracking information for an application
     */
    public function getTrackingInfo(Request $request, Application $application): JsonResponse
    {
        try {
            $user = $request->user();

            // Check if user owns this application
            if ($application->student->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access to application'
                ], 403);
            }

            $trackingInfo = $this->generateTrackingInfo($application);

            return response()->json([
                'success' => true,
                'data' => $trackingInfo,
                'message' => 'Application tracking information retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve tracking information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all applications for a student with tracking
     */
    public function getStudentApplications(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $perPage = $request->get('per_page', 15);
            $status = $request->get('status');

            $query = Application::where('student_id', $user->student->id)
                ->with(['jobListing.employer', 'jobListing.requiredSkills']);

            if ($status) {
                $query->where('status', $status);
            }

            $applications = $query->orderBy('created_at', 'desc')
                ->paginate($perPage);

            // Add tracking info to each application
            $applications->getCollection()->transform(function ($application) {
                $application->tracking_info = $this->generateTrackingInfo($application);
                return $application;
            });

            return response()->json([
                'success' => true,
                'data' => $applications,
                'message' => 'Applications retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve applications',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get application statistics
     */
    public function getApplicationStats(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $days = $request->get('days', 30);
            $startDate = now()->subDays($days);

            $stats = [
                'total_applications' => Application::where('student_id', $user->student->id)->count(),
                'applications_this_period' => Application::where('student_id', $user->student->id)
                    ->where('created_at', '>=', $startDate)
                    ->count(),
                'by_status' => Application::where('student_id', $user->student->id)
                    ->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status')
                    ->toArray(),
                'response_rate' => $this->calculateResponseRate($user->student->id),
                'average_response_time' => $this->calculateAverageResponseTime($user->student->id),
                'success_rate' => $this->calculateSuccessRate($user->student->id)
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Application statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve application statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get application timeline
     */
    public function getApplicationTimeline(Request $request, Application $application): JsonResponse
    {
        try {
            $user = $request->user();

            // Check if user owns this application
            if ($application->student->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access to application'
                ], 403);
            }

            $timeline = $this->generateApplicationTimeline($application);

            return response()->json([
                'success' => true,
                'data' => $timeline,
                'message' => 'Application timeline retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve application timeline',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate tracking information for an application
     */
    private function generateTrackingInfo(Application $application): array
    {
        $statusInfo = $this->getStatusInfo($application->status);
        $nextSteps = $this->getNextSteps($application);
        $estimatedTimeline = $this->getEstimatedTimeline($application);

        return [
            'application_id' => $application->id,
            'job_title' => $application->jobListing->title,
            'company_name' => $application->jobListing->employer->company_name,
            'current_status' => $application->status,
            'status_info' => $statusInfo,
            'applied_date' => $application->created_at,
            'last_updated' => $application->updated_at,
            'next_steps' => $nextSteps,
            'estimated_timeline' => $estimatedTimeline,
            'response_time' => $this->calculateResponseTime($application),
            'is_overdue' => $this->isResponseOverdue($application),
            'notifications' => $this->getApplicationNotifications($application)
        ];
    }

    /**
     * Get status information
     */
    private function getStatusInfo(string $status): array
    {
        $statusMap = [
            'submitted' => [
                'label' => 'Application Submitted',
                'description' => 'Your application has been successfully submitted and is under review.',
                'color' => 'blue',
                'icon' => 'check-circle'
            ],
            'under_review' => [
                'label' => 'Under Review',
                'description' => 'Your application is being reviewed by the hiring team.',
                'color' => 'yellow',
                'icon' => 'clock'
            ],
            'interviewing' => [
                'label' => 'Interviewing',
                'description' => 'You have been selected for an interview.',
                'color' => 'green',
                'icon' => 'calendar'
            ],
            'offered' => [
                'label' => 'Offer Received',
                'description' => 'Congratulations! You have received a job offer.',
                'color' => 'green',
                'icon' => 'trophy'
            ],
            'hired' => [
                'label' => 'Hired',
                'description' => 'You have been hired for this position.',
                'color' => 'green',
                'icon' => 'star'
            ],
            'rejected' => [
                'label' => 'Not Selected',
                'description' => 'Unfortunately, you were not selected for this position.',
                'color' => 'red',
                'icon' => 'x-circle'
            ],
            'withdrawn' => [
                'label' => 'Application Withdrawn',
                'description' => 'You have withdrawn your application.',
                'color' => 'gray',
                'icon' => 'minus-circle'
            ]
        ];

        return $statusMap[$status] ?? [
            'label' => 'Unknown Status',
            'description' => 'The status of your application is unknown.',
            'color' => 'gray',
            'icon' => 'question-circle'
        ];
    }

    /**
     * Get next steps for the application
     */
    private function getNextSteps(Application $application): array
    {
        $nextSteps = [];

        switch ($application->status) {
            case 'submitted':
                $nextSteps[] = 'Wait for initial review (typically 1-3 business days)';
                $nextSteps[] = 'Prepare for potential interview questions';
                $nextSteps[] = 'Update your portfolio if needed';
                break;

            case 'under_review':
                $nextSteps[] = 'Continue waiting for review completion';
                $nextSteps[] = 'Prepare for potential technical assessment';
                $nextSteps[] = 'Research the company and role';
                break;

            case 'interviewing':
                $nextSteps[] = 'Schedule and prepare for interviews';
                $nextSteps[] = 'Review the job requirements';
                $nextSteps[] = 'Prepare questions for the interviewer';
                break;

            case 'offered':
                $nextSteps[] = 'Review the offer details carefully';
                $nextSteps[] = 'Negotiate terms if necessary';
                $nextSteps[] = 'Accept or decline the offer';
                break;

            case 'hired':
                $nextSteps[] = 'Complete onboarding paperwork';
                $nextSteps[] = 'Prepare for your first day';
                $nextSteps[] = 'Connect with your new team';
                break;

            case 'rejected':
                $nextSteps[] = 'Request feedback if not provided';
                $nextSteps[] = 'Apply to other similar positions';
                $nextSteps[] = 'Improve your skills based on feedback';
                break;

            case 'withdrawn':
                $nextSteps[] = 'Apply to other positions';
                $nextSteps[] = 'Update your application materials';
                $nextSteps[] = 'Continue your job search';
                break;
        }

        return $nextSteps;
    }

    /**
     * Get estimated timeline
     */
    private function getEstimatedTimeline(Application $application): array
    {
        $timeline = [
            'submitted' => [
                'date' => $application->created_at,
                'description' => 'Application submitted'
            ]
        ];

        // Add estimated dates based on current status
        $currentDate = $application->created_at;
        
        if (in_array($application->status, ['under_review', 'interviewing', 'offered', 'hired'])) {
            $timeline['review_started'] = [
                'date' => $currentDate->addDays(2),
                'description' => 'Review process started'
            ];
        }

        if (in_array($application->status, ['interviewing', 'offered', 'hired'])) {
            $timeline['interview_scheduled'] = [
                'date' => $currentDate->addDays(5),
                'description' => 'Interview scheduled'
            ];
        }

        if (in_array($application->status, ['offered', 'hired'])) {
            $timeline['offer_received'] = [
                'date' => $currentDate->addDays(10),
                'description' => 'Job offer received'
            ];
        }

        if ($application->status === 'hired') {
            $timeline['hired'] = [
                'date' => $currentDate->addDays(14),
                'description' => 'Position accepted'
            ];
        }

        return $timeline;
    }

    /**
     * Calculate response time
     */
    private function calculateResponseTime(Application $application): ?int
    {
        if ($application->status === 'submitted') {
            return null;
        }

        $statusUpdateTime = $application->updated_at;
        $submittedTime = $application->created_at;

        return $statusUpdateTime->diffInDays($submittedTime);
    }

    /**
     * Check if response is overdue
     */
    private function isResponseOverdue(Application $application): bool
    {
        if ($application->status !== 'submitted') {
            return false;
        }

        $daysSinceSubmission = $application->created_at->diffInDays(now());
        return $daysSinceSubmission > 7; // Consider overdue after 7 days
    }

    /**
     * Get application notifications
     */
    private function getApplicationNotifications(Application $application): array
    {
        return Notification::where('user_id', $application->student->user_id)
            ->where('notifiable_type', 'App\Models\Application')
            ->where('notifiable_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get(['id', 'title', 'message', 'created_at', 'is_read'])
            ->toArray();
    }

    /**
     * Generate application timeline
     */
    private function generateApplicationTimeline(Application $application): array
    {
        $timeline = [];

        // Application submitted
        $timeline[] = [
            'date' => $application->created_at,
            'event' => 'Application Submitted',
            'description' => 'Your application was successfully submitted',
            'status' => 'completed'
        ];

        // Status changes
        if ($application->status !== 'submitted') {
            $timeline[] = [
                'date' => $application->updated_at,
                'event' => $this->getStatusInfo($application->status)['label'],
                'description' => $this->getStatusInfo($application->status)['description'],
                'status' => 'completed'
            ];
        }

        // Add future estimated events
        $estimatedEvents = $this->getEstimatedTimeline($application);
        foreach ($estimatedEvents as $event => $details) {
            if ($event !== 'submitted') {
                $timeline[] = [
                    'date' => $details['date'],
                    'event' => $details['description'],
                    'description' => 'Estimated timeline event',
                    'status' => 'pending'
                ];
            }
        }

        // Sort by date
        usort($timeline, function ($a, $b) {
            return $a['date'] <=> $b['date'];
        });

        return $timeline;
    }

    /**
     * Calculate response rate
     */
    private function calculateResponseRate(int $studentId): float
    {
        $totalApplications = Application::where('student_id', $studentId)->count();
        $respondedApplications = Application::where('student_id', $studentId)
            ->whereNotIn('status', ['submitted', 'withdrawn'])
            ->count();

        return $totalApplications > 0 ? round(($respondedApplications / $totalApplications) * 100, 2) : 0;
    }

    /**
     * Calculate average response time
     */
    private function calculateAverageResponseTime(int $studentId): float
    {
        $applications = Application::where('student_id', $studentId)
            ->whereNotIn('status', ['submitted', 'withdrawn'])
            ->get();

        if ($applications->isEmpty()) {
            return 0;
        }

        $totalDays = 0;
        foreach ($applications as $application) {
            $totalDays += $application->created_at->diffInDays($application->updated_at);
        }

        return round($totalDays / $applications->count(), 1);
    }

    /**
     * Calculate success rate
     */
    private function calculateSuccessRate(int $studentId): float
    {
        $totalApplications = Application::where('student_id', $studentId)->count();
        $successfulApplications = Application::where('student_id', $studentId)
            ->whereIn('status', ['offered', 'hired'])
            ->count();

        return $totalApplications > 0 ? round(($successfulApplications / $totalApplications) * 100, 2) : 0;
    }
} 