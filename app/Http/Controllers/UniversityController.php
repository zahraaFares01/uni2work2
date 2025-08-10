<?php

namespace App\Http\Controllers;

use App\Models\{University, UniversityAdmin, UniversityReport, Student};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Validator, Storage};

class UniversityController extends Controller
{
    /**
     * Display a listing of universities with filtering
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = University::withCount(['students', 'admins']);

            // Apply filters
            if ($request->has('country')) {
                $query->where('country', $request->country);
            }

            if ($request->has('type')) {
                $query->where('type', $request->type);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            $universities = $query->orderBy('name')->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $universities,
                'message' => 'Universities retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve universities',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created university
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:universities,name',
                'location' => 'required|string|max:255',
                'country' => 'required|string|max:100',
                'type' => 'required|string|in:public,private,international',
                'description' => 'required|string|max:2000',
                'website' => 'required|url|max:255',
                'contact_email' => 'required|email|max:255',
                'contact_phone' => 'nullable|string|max:20',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'accreditation' => 'nullable|string|max:500',
                'ranking' => 'nullable|integer|min:1',
                'founded_year' => 'nullable|integer|min:1800|max:' . date('Y')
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
                $data['logo_url'] = $request->file('logo')->store('universities/logos', 'public');
            }

            $university = University::create($data);

            return response()->json([
                'success' => true,
                'data' => $university,
                'message' => 'University created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create university',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified university
     */
    public function show(University $university): JsonResponse
    {
        try {
            $university->load(['students.user', 'admins.user', 'reports']);

            return response()->json([
                'success' => true,
                'data' => $university,
                'message' => 'University retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve university',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified university
     */
    public function update(Request $request, University $university): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|string|max:255|unique:universities,name,' . $university->id,
                'location' => 'sometimes|string|max:255',
                'country' => 'sometimes|string|max:100',
                'type' => 'sometimes|string|in:public,private,international',
                'description' => 'sometimes|string|max:2000',
                'website' => 'sometimes|url|max:255',
                'contact_email' => 'sometimes|email|max:255',
                'contact_phone' => 'nullable|string|max:20',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'accreditation' => 'nullable|string|max:500',
                'ranking' => 'nullable|integer|min:1',
                'founded_year' => 'nullable|integer|min:1800|max:' . date('Y')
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
                if ($university->logo_url) {
                    Storage::delete($university->logo_url);
                }
                $data['logo_url'] = $request->file('logo')->store('universities/logos', 'public');
            }

            $university->update($data);

            return response()->json([
                'success' => true,
                'data' => $university,
                'message' => 'University updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update university',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified university
     */
    public function destroy(University $university): JsonResponse
    {
        try {
            // Delete logo if exists
            if ($university->logo_url) {
                Storage::delete($university->logo_url);
            }

            $university->delete();

            return response()->json([
                'success' => true,
                'message' => 'University deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete university',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get university students
     */
    public function students(University $university): JsonResponse
    {
        try {
            $students = $university->students()
                ->with(['user', 'skills'])
                ->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $students,
                'message' => 'University students retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve university students',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get university reports
     */
    public function reports(University $university): JsonResponse
    {
        try {
            $reports = $university->reports()
                ->orderBy('generated_at', 'desc')
                ->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $reports,
                'message' => 'University reports retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve university reports',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get university statistics
     */
    public function statistics(University $university): JsonResponse
    {
        try {
            $stats = [
                'total_students' => $university->students()->count(),
                'active_students' => $university->students()->whereHas('user', function ($q) {
                    $q->where('status', 'active');
                })->count(),
                'graduated_students' => $university->students()->where('graduation_year', '<=', date('Y'))->count(),
                'employment_rate' => $university->students()->whereHas('applications', function ($q) {
                    $q->where('status', 'accepted');
                })->count(),
                'average_gpa' => $university->students()->avg('gpa'),
                'top_majors' => $university->students()
                    ->select('major', \DB::raw('count(*) as count'))
                    ->groupBy('major')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->get(),
                'reports_count' => $university->reports()->count(),
                'admins_count' => $university->admins()->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'University statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve university statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search universities
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->get('query');
            
            if (!$query) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search query is required'
                ], 400);
            }

            $universities = University::where('name', 'like', "%{$query}%")
                ->orWhere('location', 'like', "%{$query}%")
                ->orWhere('country', 'like', "%{$query}%")
                ->withCount(['students', 'admins'])
                ->limit(20)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $universities,
                'message' => 'University search completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to search universities',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get universities by country
     */
    public function byCountry(Request $request): JsonResponse
    {
        try {
            $country = $request->get('country');
            
            if (!$country) {
                return response()->json([
                    'success' => false,
                    'message' => 'Country parameter is required'
                ], 400);
            }

            $universities = University::where('country', $country)
                ->withCount(['students', 'admins'])
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $universities,
                'message' => 'Universities by country retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve universities by country',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get university countries
     */
    public function countries(): JsonResponse
    {
        try {
            $countries = University::select('country')
                ->distinct()
                ->orderBy('country')
                ->pluck('country');

            return response()->json([
                'success' => true,
                'data' => $countries,
                'message' => 'University countries retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve university countries',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 