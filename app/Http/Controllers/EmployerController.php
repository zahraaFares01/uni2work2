<?php

namespace App\Http\Controllers;

use App\Models\{Employer, JobListing, TalentPool, EmployerSubscription};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Storage, Validator};
use Illuminate\Validation\Rule;

class EmployerController extends Controller
{
    /**
     * Display a listing of employers with optional filtering
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Employer::with(['user', 'subscription']);

            // Apply filters
            if ($request->has('industry')) {
                $query->where('industry', $request->industry);
            }

            if ($request->has('company_size')) {
                $query->where('company_size', $request->company_size);
            }

            if ($request->has('is_verified')) {
                $query->where('is_verified', $request->is_verified);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('company_name', 'like', "%{$search}%")
                      ->orWhere('industry', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            $employers = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $employers,
                'message' => 'Employers retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve employers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created employer
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id|unique:employers,user_id',
                'company_name' => 'required|string|max:255',
                'industry' => 'required|string|max:100',
                'company_size' => 'required|string|in:startup,small,medium,large,enterprise',
                'website' => 'required|url|max:255',
                'company_reg_number' => 'nullable|string|max:100',
                'description' => 'required|string|max:2000',
                'hr_contact_email' => 'required|email|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $data['logo_url'] = $request->file('logo')->store('employers/logos', 'public');
            }

            $employer = Employer::create($data);

            return response()->json([
                'success' => true,
                'data' => $employer->load(['user']),
                'message' => 'Employer created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create employer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified employer
     */
    public function show(Employer $employer): JsonResponse
    {
        try {
            $employer->load(['user', 'subscription', 'jobListings', 'talentPools']);

            return response()->json([
                'success' => true,
                'data' => $employer,
                'message' => 'Employer retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve employer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified employer
     */
    public function update(Request $request, Employer $employer): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'company_name' => 'sometimes|string|max:255',
                'industry' => 'sometimes|string|max:100',
                'company_size' => 'sometimes|string|in:startup,small,medium,large,enterprise',
                'website' => 'sometimes|url|max:255',
                'company_reg_number' => 'nullable|string|max:100',
                'description' => 'sometimes|string|max:2000',
                'hr_contact_email' => 'sometimes|email|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();

            // Handle logo upload
            if ($request->hasFile('logo')) {
                if ($employer->logo_url) {
                    Storage::delete($employer->logo_url);
                }
                $data['logo_url'] = $request->file('logo')->store('employers/logos', 'public');
            }

            $employer->update($data);

            return response()->json([
                'success' => true,
                'data' => $employer->load(['user']),
                'message' => 'Employer updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update employer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified employer
     */
    public function destroy(Employer $employer): JsonResponse
    {
        try {
            // Delete logo if exists
            if ($employer->logo_url) {
                Storage::delete($employer->logo_url);
            }

            $employer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Employer deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete employer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify an employer
     */
    public function verify(Employer $employer): JsonResponse
    {
        try {
            $employer->update([
                'is_verified' => true,
                'verification_date' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Employer verified successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify employer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employer's job listings
     */
    public function jobListings(Employer $employer): JsonResponse
    {
        try {
            $jobListings = $employer->jobListings()->with(['requiredSkills.skill'])->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $jobListings,
                'message' => 'Employer job listings retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve employer job listings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employer's talent pools
     */
    public function talentPools(Employer $employer): JsonResponse
    {
        try {
            $talentPools = $employer->talentPools()->with(['students.user'])->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $talentPools,
                'message' => 'Employer talent pools retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve employer talent pools',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employer's subscription
     */
    public function subscription(Employer $employer): JsonResponse
    {
        try {
            $subscription = $employer->subscription()->with('package')->first();

            return response()->json([
                'success' => true,
                'data' => $subscription,
                'message' => 'Employer subscription retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve employer subscription',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employer statistics
     */
    public function statistics(Employer $employer): JsonResponse
    {
        try {
            $stats = [
                'total_job_listings' => $employer->jobListings()->count(),
                'active_job_listings' => $employer->jobListings()->where('status', 'active')->count(),
                'total_applications' => $employer->jobListings()->withCount('applications')->get()->sum('applications_count'),
                'talent_pools_count' => $employer->talentPools()->count(),
                'total_candidates' => $employer->talentPools()->withCount('students')->get()->sum('students_count'),
                'is_verified' => $employer->is_verified,
                'subscription_status' => $employer->subscription ? $employer->subscription->status : 'none'
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Employer statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve employer statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 