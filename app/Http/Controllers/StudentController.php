<?php

namespace App\Http\Controllers;

use App\Models\{Student, University, Skill, User};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Storage, Validator};
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of students with optional filtering
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Student::with(['user', 'university', 'skills']);

            // Apply filters
            if ($request->has('university_id')) {
                $query->where('university_id', $request->university_id);
            }

            if ($request->has('graduation_year')) {
                $query->where('graduation_year', $request->graduation_year);
            }

            if ($request->has('major')) {
                $query->where('major', 'like', '%' . $request->major . '%');
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $students = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $students,
                'message' => 'Students retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve students',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created student
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id|unique:students,user_id',
                'university_id' => 'required|exists:universities,id',
                'phone' => 'required|string|max:20',
                'location' => 'required|string|max:255',
                'graduation_year' => 'required|integer|min:' . (date('Y') - 10) . '|max:' . (date('Y') + 5),
                'degree_type' => 'required|string|max:100',
                'major' => 'required|string|max:255',
                'gpa' => 'nullable|numeric|min:0|max:4.0',
                'bio' => 'nullable|string|max:1000',
                'resume_url' => 'nullable|url',
                'linkedin_url' => 'nullable|url',
                'social_links' => 'nullable|array'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $student = Student::create($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $student->load(['user', 'university']),
                'message' => 'Student created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified student
     */
    public function show(Student $student): JsonResponse
    {
        try {
            $student->load(['user', 'university', 'skills', 'applications', 'roadmap']);

            return response()->json([
                'success' => true,
                'data' => $student,
                'message' => 'Student retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified student
     */
    public function update(Request $request, Student $student): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'phone' => 'sometimes|string|max:20',
                'location' => 'sometimes|string|max:255',
                'graduation_year' => 'sometimes|integer|min:' . (date('Y') - 10) . '|max:' . (date('Y') + 5),
                'degree_type' => 'sometimes|string|max:100',
                'major' => 'sometimes|string|max:255',
                'gpa' => 'nullable|numeric|min:0|max:4.0',
                'bio' => 'nullable|string|max:1000',
                'resume_url' => 'nullable|url',
                'linkedin_url' => 'nullable|url',
                'social_links' => 'nullable|array',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();

            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                if ($student->profile_picture) {
                    Storage::delete($student->profile_picture);
                }
                $data['profile_picture'] = $request->file('profile_picture')->store('students/profile_pictures', 'public');
            }

            $student->update($data);

            return response()->json([
                'success' => true,
                'data' => $student->load(['user', 'university']),
                'message' => 'Student updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified student
     */
    public function destroy(Student $student): JsonResponse
    {
        try {
            // Delete profile picture if exists
            if ($student->profile_picture) {
                Storage::delete($student->profile_picture);
            }

            $student->delete();

            return response()->json([
                'success' => true,
                'message' => 'Student deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get student's skills
     */
    public function skills(Student $student): JsonResponse
    {
        try {
            $skills = $student->skills()->withPivot(['proficiency_level', 'verified', 'verified_at'])->get();

            return response()->json([
                'success' => true,
                'data' => $skills,
                'message' => 'Student skills retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve student skills',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add skills to student
     */
    public function addSkills(Request $request, Student $student): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'skill_ids' => 'required|array',
                'skill_ids.*' => 'exists:skills,id',
                'proficiency_levels' => 'required|array',
                'proficiency_levels.*' => 'in:beginner,intermediate,advanced,expert'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $skillData = [];
            foreach ($request->skill_ids as $index => $skillId) {
                $skillData[$skillId] = [
                    'proficiency_level' => $request->proficiency_levels[$index] ?? 'beginner',
                    'verified' => false
                ];
            }

            $student->skills()->attach($skillData);

            return response()->json([
                'success' => true,
                'message' => 'Skills added to student successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add skills to student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get student's applications
     */
    public function applications(Student $student): JsonResponse
    {
        try {
            $applications = $student->applications()->with(['jobListing.employer'])->paginate(15);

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
     * Get student's roadmap
     */
    public function roadmap(Student $student): JsonResponse
    {
        try {
            $roadmap = $student->roadmap()->with('steps')->first();

            return response()->json([
                'success' => true,
                'data' => $roadmap,
                'message' => 'Student roadmap retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve student roadmap',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 