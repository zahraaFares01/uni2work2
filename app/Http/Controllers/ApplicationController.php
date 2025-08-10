<?php

namespace App\Http\Controllers;

use App\Models\{Application, JobListing, Student, Notification};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Validator, DB};
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications with filtering
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Application::with(['student.user', 'jobListing.employer.user']);

            // Apply filters
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('job_listing_id')) {
                $query->where('job_listing_id', $request->job_listing_id);
            }

            if ($request->has('student_id')) {
                $query->where('student_id', $request->student_id);
            }

            if ($request->has('employer_id')) {
                $query->whereHas('jobListing', function ($q) use ($request) {
                    $q->where('employer_id', $request->employer_id);
                });
            }

            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $applications = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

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
     * Store a newly created application
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'job_listing_id' => 'required|exists:job_listings,id',
                'student_id' => 'required|exists:students,id',
                'cover_letter' => 'required|string|max:2000',
                'resume_url' => 'nullable|url',
                'portfolio_url' => 'nullable|url',
                'expected_salary' => 'nullable|numeric|min:0',
                'availability_date' => 'nullable|date|after:today',
                'additional_notes' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check if student already applied to this job
            $existingApplication = Application::where('student_id', $request->student_id)
                ->where('job_listing_id', $request->job_listing_id)
                ->first();

            if ($existingApplication) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already applied to this job'
                ], 409);
            }

            // Check if job listing is still active
            $jobListing = JobListing::find($request->job_listing_id);
            if ($jobListing->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'This job listing is no longer accepting applications'
                ], 400);
            }

            $application = Application::create($validator->validated());

            // Create notification for employer
            Notification::create([
                'user_id' => $jobListing->employer->user_id,
                'title' => 'New Job Application',
                'message' => "New application received for {$jobListing->title}",
                'type' => 'application_received',
                'data' => [
                    'application_id' => $application->id,
                    'job_listing_id' => $jobListing->id,
                    'student_name' => $application->student->user->name
                ]
            ]);

            return response()->json([
                'success' => true,
                'data' => $application->load(['student.user', 'jobListing.employer.user']),
                'message' => 'Application submitted successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit application',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified application
     */
    public function show(Application $application): JsonResponse
    {
        try {
            $application->load([
                'student.user',
                'student.skills',
                'jobListing.employer.user',
                'jobListing.requiredSkills.skill'
            ]);

            return response()->json([
                'success' => true,
                'data' => $application,
                'message' => 'Application retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve application',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified application
     */
    public function update(Request $request, Application $application): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'sometimes|string|in:pending,reviewing,shortlisted,accepted,rejected,withdrawn',
                'employer_notes' => 'nullable|string|max:1000',
                'interview_date' => 'nullable|date|after:today',
                'interview_location' => 'nullable|string|max:255',
                'interview_type' => 'nullable|string|in:phone,video,onsite',
                'salary_offered' => 'nullable|numeric|min:0',
                'offer_details' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $oldStatus = $application->status;
            $application->update($validator->validated());

            // Create notification for student if status changed
            if ($oldStatus !== $application->status) {
                $statusMessages = [
                    'reviewing' => 'Your application is being reviewed',
                    'shortlisted' => 'Congratulations! You have been shortlisted',
                    'accepted' => 'Congratulations! Your application has been accepted',
                    'rejected' => 'Your application was not selected for this position'
                ];

                if (isset($statusMessages[$application->status])) {
                    Notification::create([
                        'user_id' => $application->student->user_id,
                        'title' => 'Application Status Update',
                        'message' => $statusMessages[$application->status],
                        'type' => 'application_status_update',
                        'data' => [
                            'application_id' => $application->id,
                            'job_listing_id' => $application->job_listing_id,
                            'status' => $application->status
                        ]
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $application->load(['student.user', 'jobListing.employer.user']),
                'message' => 'Application updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update application',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified application
     */
    public function destroy(Application $application): JsonResponse
    {
        try {
            $application->delete();

            return response()->json([
                'success' => true,
                'message' => 'Application deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete application',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update application status
     */
    public function updateStatus(Request $request, Application $application): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|string|in:pending,reviewing,shortlisted,accepted,rejected,withdrawn',
                'notes' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $oldStatus = $application->status;
            $application->update($validator->validated());

            // Create notification for student
            $statusMessages = [
                'reviewing' => 'Your application is being reviewed',
                'shortlisted' => 'Congratulations! You have been shortlisted',
                'accepted' => 'Congratulations! Your application has been accepted',
                'rejected' => 'Your application was not selected for this position'
            ];

            if (isset($statusMessages[$application->status])) {
                Notification::create([
                    'user_id' => $application->student->user_id,
                    'title' => 'Application Status Update',
                    'message' => $statusMessages[$application->status],
                    'type' => 'application_status_update',
                    'data' => [
                        'application_id' => $application->id,
                        'job_listing_id' => $application->job_listing_id,
                        'status' => $application->status
                    ]
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $application->load(['student.user', 'jobListing.employer.user']),
                'message' => 'Application status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update application status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get application statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            $query = Application::query();

            // Apply filters
            if ($request->has('employer_id')) {
                $query->whereHas('jobListing', function ($q) use ($request) {
                    $q->where('employer_id', $request->employer_id);
                });
            }

            if ($request->has('student_id')) {
                $query->where('student_id', $request->student_id);
            }

            $stats = [
                'total_applications' => $query->count(),
                'pending_applications' => (clone $query)->where('status', 'pending')->count(),
                'reviewing_applications' => (clone $query)->where('status', 'reviewing')->count(),
                'shortlisted_applications' => (clone $query)->where('status', 'shortlisted')->count(),
                'accepted_applications' => (clone $query)->where('status', 'accepted')->count(),
                'rejected_applications' => (clone $query)->where('status', 'rejected')->count(),
                'withdrawn_applications' => (clone $query)->where('status', 'withdrawn')->count(),
                'applications_this_month' => (clone $query)->whereMonth('created_at', now()->month)->count(),
                'applications_this_year' => (clone $query)->whereYear('created_at', now()->year)->count()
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
     * Get applications by student
     */
    public function byStudent(Student $student): JsonResponse
    {
        try {
            $applications = $student->applications()
                ->with(['jobListing.employer.user'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $applications,
                'message' => 'Student applications retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve student applications',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get applications by job listing
     */
    public function byJobListing(JobListing $jobListing): JsonResponse
    {
        try {
            $applications = $jobListing->applications()
                ->with(['student.user', 'student.skills'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $applications,
                'message' => 'Job listing applications retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve job listing applications',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 