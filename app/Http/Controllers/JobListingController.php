<?php

namespace App\Http\Controllers;

use App\Models\{JobListing, Employer, Skill, Application, JobRequiredSkill};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Validator};
use Illuminate\Validation\Rule;

class JobListingController extends Controller
{
    /**
     * Display a listing of job listings with advanced filtering
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = JobListing::with(['employer.user', 'requiredSkills.skill']);

            // Apply filters
            if ($request->has('employer_id')) {
                $query->where('employer_id', $request->employer_id);
            }

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('job_type')) {
                $query->where('job_type', $request->job_type);
            }

            if ($request->has('experience_level')) {
                $query->where('experience_level', $request->experience_level);
            }

            if ($request->has('location')) {
                $query->where('location', 'like', '%' . $request->location . '%');
            }

            if ($request->has('salary_min')) {
                $query->where('salary_min', '>=', $request->salary_min);
            }

            if ($request->has('salary_max')) {
                $query->where('salary_max', '<=', $request->salary_max);
            }

            if ($request->has('skill_ids')) {
                $skillIds = explode(',', $request->skill_ids);
                $query->whereHas('requiredSkills', function ($q) use ($skillIds) {
                    $q->whereIn('skill_id', $skillIds);
                });
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('company_name', 'like', "%{$search}%")
                      ->orWhereHas('employer', function ($employerQuery) use ($search) {
                          $employerQuery->where('company_name', 'like', "%{$search}%");
                      });
                });
            }

            // Sort by relevance, date, or salary
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $jobListings = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $jobListings,
                'message' => 'Job listings retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve job listings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created job listing
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'employer_id' => 'required|exists:employers,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:5000',
                'requirements' => 'required|string|max:2000',
                'job_type' => 'required|string|in:full-time,part-time,contract,internship,freelance',
                'experience_level' => 'required|string|in:entry,junior,mid-level,senior,lead,executive',
                'location' => 'required|string|max:255',
                'salary_min' => 'nullable|numeric|min:0',
                'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
                'benefits' => 'nullable|string|max:1000',
                'application_deadline' => 'nullable|date|after:today',
                'skill_ids' => 'required|array|min:1',
                'skill_ids.*' => 'exists:skills,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();
            $skillIds = $data['skill_ids'];
            unset($data['skill_ids']);

            $jobListing = JobListing::create($data);

            // Attach required skills
            $skillData = [];
            foreach ($skillIds as $skillId) {
                $skillData[$skillId] = [
                    'importance_level' => 'required'
                ];
            }
            $jobListing->requiredSkills()->attach($skillData);

            return response()->json([
                'success' => true,
                'data' => $jobListing->load(['employer.user', 'requiredSkills.skill']),
                'message' => 'Job listing created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create job listing',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified job listing
     */
    public function show(JobListing $jobListing): JsonResponse
    {
        try {
            $jobListing->load([
                'employer.user',
                'requiredSkills.skill',
                'applications.student.user'
            ]);

            return response()->json([
                'success' => true,
                'data' => $jobListing,
                'message' => 'Job listing retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve job listing',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified job listing
     */
    public function update(Request $request, JobListing $jobListing): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|string|max:255',
                'description' => 'sometimes|string|max:5000',
                'requirements' => 'sometimes|string|max:2000',
                'job_type' => 'sometimes|string|in:full-time,part-time,contract,internship,freelance',
                'experience_level' => 'sometimes|string|in:entry,junior,mid-level,senior,lead,executive',
                'location' => 'sometimes|string|max:255',
                'salary_min' => 'nullable|numeric|min:0',
                'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
                'benefits' => 'nullable|string|max:1000',
                'application_deadline' => 'nullable|date|after:today',
                'status' => 'sometimes|string|in:active,inactive,draft,closed',
                'skill_ids' => 'sometimes|array|min:1',
                'skill_ids.*' => 'exists:skills,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();
            $skillIds = $data['skill_ids'] ?? null;
            unset($data['skill_ids']);

            $jobListing->update($data);

            // Update required skills if provided
            if ($skillIds) {
                $skillData = [];
                foreach ($skillIds as $skillId) {
                    $skillData[$skillId] = [
                        'importance_level' => 'required'
                    ];
                }
                $jobListing->requiredSkills()->sync($skillData);
            }

            return response()->json([
                'success' => true,
                'data' => $jobListing->load(['employer.user', 'requiredSkills.skill']),
                'message' => 'Job listing updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update job listing',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified job listing
     */
    public function destroy(JobListing $jobListing): JsonResponse
    {
        try {
            $jobListing->delete();

            return response()->json([
                'success' => true,
                'message' => 'Job listing deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete job listing',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get job listing applications
     */
    public function applications(JobListing $jobListing): JsonResponse
    {
        try {
            $applications = $jobListing->applications()
                ->with(['student.user', 'student.skills'])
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

    /**
     * Search job listings with advanced filters
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = JobListing::with(['employer.user', 'requiredSkills.skill'])
                ->where('status', 'active');

            // Advanced search filters
            if ($request->has('keywords')) {
                $keywords = explode(' ', $request->keywords);
                $query->where(function ($q) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $q->where(function ($subQ) use ($keyword) {
                            $subQ->where('title', 'like', "%{$keyword}%")
                                 ->orWhere('description', 'like', "%{$keyword}%")
                                 ->orWhere('requirements', 'like', "%{$keyword}%");
                        });
                    }
                });
            }

            if ($request->has('location')) {
                $query->where('location', 'like', '%' . $request->location . '%');
            }

            if ($request->has('job_types')) {
                $jobTypes = explode(',', $request->job_types);
                $query->whereIn('job_type', $jobTypes);
            }

            if ($request->has('experience_levels')) {
                $levels = explode(',', $request->experience_levels);
                $query->whereIn('experience_level', $levels);
            }

            if ($request->has('salary_range')) {
                $range = explode('-', $request->salary_range);
                if (count($range) === 2) {
                    $query->where('salary_min', '>=', $range[0])
                          ->where('salary_max', '<=', $range[1]);
                }
            }

            if ($request->has('skills')) {
                $skills = explode(',', $request->skills);
                $query->whereHas('requiredSkills', function ($q) use ($skills) {
                    $q->whereIn('skill_id', $skills);
                });
            }

            // Sort options
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $results = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $results,
                'message' => 'Job search completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to search job listings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get similar job listings
     */
    public function similar(JobListing $jobListing): JsonResponse
    {
        try {
            $similarJobs = JobListing::with(['employer.user', 'requiredSkills.skill'])
                ->where('id', '!=', $jobListing->id)
                ->where('status', 'active')
                ->where(function ($query) use ($jobListing) {
                    $query->where('job_type', $jobListing->job_type)
                          ->orWhere('experience_level', $jobListing->experience_level)
                          ->orWhere('location', 'like', '%' . $jobListing->location . '%');
                })
                ->orWhereHas('requiredSkills', function ($q) use ($jobListing) {
                    $q->whereIn('skill_id', $jobListing->requiredSkills->pluck('skill_id'));
                })
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $similarJobs,
                'message' => 'Similar job listings retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve similar job listings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get job listing statistics
     */
    public function statistics(JobListing $jobListing): JsonResponse
    {
        try {
            $stats = [
                'total_applications' => $jobListing->applications()->count(),
                'pending_applications' => $jobListing->applications()->where('status', 'pending')->count(),
                'accepted_applications' => $jobListing->applications()->where('status', 'accepted')->count(),
                'rejected_applications' => $jobListing->applications()->where('status', 'rejected')->count(),
                'days_since_posted' => $jobListing->created_at->diffInDays(now()),
                'is_active' => $jobListing->status === 'active',
                'application_deadline_passed' => $jobListing->application_deadline ? now()->isAfter($jobListing->application_deadline) : false
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Job listing statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve job listing statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 