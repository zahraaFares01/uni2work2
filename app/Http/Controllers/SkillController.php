<?php

namespace App\Http\Controllers;

use App\Models\{Skill, SkillTrend, Student, JobListing};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Validator, DB};

class SkillController extends Controller
{
    /**
     * Display a listing of skills with filtering
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Skill::withCount(['students', 'jobListings']);

            // Apply filters
            if ($request->has('category')) {
                $query->where('category', $request->category);
            }

            if ($request->has('demand_level')) {
                $query->where('demand_level', $request->demand_level);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            }

            // Sort options
            $sortBy = $request->get('sort_by', 'name');
            $sortOrder = $request->get('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);

            $skills = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $skills,
                'message' => 'Skills retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve skills',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created skill
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:skills,name',
                'description' => 'required|string|max:1000',
                'category' => 'required|string|max:100',
                'demand_level' => 'required|string|in:low,medium,high,critical',
                'difficulty_level' => 'required|string|in:beginner,intermediate,advanced,expert',
                'estimated_learning_hours' => 'nullable|integer|min:1',
                'prerequisites' => 'nullable|string|max:500',
                'resources' => 'nullable|array',
                'resources.*' => 'string|url'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $skill = Skill::create($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $skill,
                'message' => 'Skill created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create skill',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified skill
     */
    public function show(Skill $skill): JsonResponse
    {
        try {
            $skill->load(['students', 'jobListings.employer']);

            return response()->json([
                'success' => true,
                'data' => $skill,
                'message' => 'Skill retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve skill',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified skill
     */
    public function update(Request $request, Skill $skill): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|string|max:255|unique:skills,name,' . $skill->id,
                'description' => 'sometimes|string|max:1000',
                'category' => 'sometimes|string|max:100',
                'demand_level' => 'sometimes|string|in:low,medium,high,critical',
                'difficulty_level' => 'sometimes|string|in:beginner,intermediate,advanced,expert',
                'estimated_learning_hours' => 'nullable|integer|min:1',
                'prerequisites' => 'nullable|string|max:500',
                'resources' => 'nullable|array',
                'resources.*' => 'string|url'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $skill->update($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $skill,
                'message' => 'Skill updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update skill',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified skill
     */
    public function destroy(Skill $skill): JsonResponse
    {
        try {
            $skill->delete();

            return response()->json([
                'success' => true,
                'message' => 'Skill deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete skill',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get skill trends
     */
    public function trends(Request $request): JsonResponse
    {
        try {
            $query = SkillTrend::with('skill');

            if ($request->has('skill_id')) {
                $query->where('skill_id', $request->skill_id);
            }

            if ($request->has('period')) {
                $period = $request->period;
                switch ($period) {
                    case 'month':
                        $query->where('created_at', '>=', now()->subMonth());
                        break;
                    case 'quarter':
                        $query->where('created_at', '>=', now()->subQuarter());
                        break;
                    case 'year':
                        $query->where('created_at', '>=', now()->subYear());
                        break;
                }
            }

            $trends = $query->orderBy('created_at', 'desc')->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $trends,
                'message' => 'Skill trends retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve skill trends',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get skills by category
     */
    public function byCategory(Request $request): JsonResponse
    {
        try {
            $category = $request->get('category');
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category parameter is required'
                ], 400);
            }

            $skills = Skill::where('category', $category)
                ->withCount(['students', 'jobListings'])
                ->orderBy('demand_level', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $skills,
                'message' => 'Skills by category retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve skills by category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get most demanded skills
     */
    public function mostDemanded(Request $request): JsonResponse
    {
        try {
            $limit = $request->get('limit', 10);
            
            $skills = Skill::withCount(['students', 'jobListings'])
                ->where('demand_level', 'in', ['high', 'critical'])
                ->orderBy('job_listings_count', 'desc')
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $skills,
                'message' => 'Most demanded skills retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve most demanded skills',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get skill statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = [
                'total_skills' => Skill::count(),
                'skills_by_category' => Skill::select('category', DB::raw('count(*) as count'))
                    ->groupBy('category')
                    ->get(),
                'skills_by_demand_level' => Skill::select('demand_level', DB::raw('count(*) as count'))
                    ->groupBy('demand_level')
                    ->get(),
                'skills_by_difficulty' => Skill::select('difficulty_level', DB::raw('count(*) as count'))
                    ->groupBy('difficulty_level')
                    ->get(),
                'most_popular_skills' => Skill::withCount('students')
                    ->orderBy('students_count', 'desc')
                    ->limit(10)
                    ->get(),
                'most_required_skills' => Skill::withCount('jobListings')
                    ->orderBy('job_listings_count', 'desc')
                    ->limit(10)
                    ->get()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Skill statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve skill statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search skills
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

            $skills = Skill::where('name', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->orWhere('category', 'like', "%{$query}%")
                ->withCount(['students', 'jobListings'])
                ->limit(20)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $skills,
                'message' => 'Skill search completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to search skills',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get skill categories
     */
    public function categories(): JsonResponse
    {
        try {
            $categories = Skill::select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category');

            return response()->json([
                'success' => true,
                'data' => $categories,
                'message' => 'Skill categories retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve skill categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 