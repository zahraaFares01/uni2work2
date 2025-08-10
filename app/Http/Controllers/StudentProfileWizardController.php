<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Skill;
use App\Models\University;
use App\Http\Requests\StudentProfileWizardRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StudentProfileWizardController extends Controller
{
    /**
     * Get the current wizard step for a student
     */
    public function getCurrentStep(Request $request): JsonResponse
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student profile not found'
            ], 404);
        }

        $progress = $this->calculateProfileProgress($student);
        $currentStep = $this->determineCurrentStep($student);

        return response()->json([
            'success' => true,
            'data' => [
                'current_step' => $currentStep,
                'progress' => $progress,
                'total_steps' => 5,
                'completed_steps' => $this->getCompletedSteps($student)
            ]
        ]);
    }

    /**
     * Update basic information (Step 1)
     */
    public function updateBasicInfo(StudentProfileWizardRequest $request): JsonResponse
    {
        $student = Auth::user()->student;
        
        $validated = $request->validated();
        
        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            if ($student->profile_picture) {
                Storage::delete('public/' . $student->profile_picture);
            }
            $validated['profile_picture'] = $request->file('profile_picture')->store('students/profile-pictures', 'public');
        }

        $student->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Basic information updated successfully',
            'data' => [
                'student' => $student->fresh(),
                'next_step' => 2
            ]
        ]);
    }

    /**
     * Update academic information (Step 2)
     */
    public function updateAcademicInfo(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'university_id' => 'required|exists:universities,id',
            'graduation_year' => 'required|integer|min:' . (date('Y') - 10) . '|max:' . (date('Y') + 10),
            'degree_type' => 'required|in:bachelor,master,phd,diploma,certificate',
            'major' => 'required|string|max:255',
            'gpa' => 'nullable|numeric|min:0|max:4',
            'current_semester' => 'nullable|integer|min:1|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Auth::user()->student;
        $student->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Academic information updated successfully',
            'data' => [
                'student' => $student->fresh(),
                'next_step' => 3
            ]
        ]);
    }

    /**
     * Update skills assessment (Step 3)
     */
    public function updateSkillsAssessment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'skills' => 'required|array|min:1',
            'skills.*.skill_id' => 'required|exists:skills,id',
            'skills.*.proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'skills.*.years_experience' => 'nullable|numeric|min:0|max:50',
            'skills.*.is_certified' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Auth::user()->student;
        
        // Sync skills with pivot data
        $skillsData = [];
        foreach ($request->skills as $skillData) {
            $skillsData[$skillData['skill_id']] = [
                'proficiency_level' => $skillData['proficiency_level'],
                'years_experience' => $skillData['years_experience'] ?? 0,
                'is_certified' => $skillData['is_certified'] ?? false,
                'assessed_at' => now()
            ];
        }
        
        $student->skills()->sync($skillsData);

        return response()->json([
            'success' => true,
            'message' => 'Skills assessment updated successfully',
            'data' => [
                'student' => $student->fresh()->load('skills'),
                'next_step' => 4
            ]
        ]);
    }

    /**
     * Update career preferences (Step 4)
     */
    public function updateCareerPreferences(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'preferred_industries' => 'required|array|min:1',
            'preferred_industries.*' => 'string|max:255',
            'preferred_job_types' => 'required|array|min:1',
            'preferred_job_types.*' => 'in:full-time,part-time,contract,internship,freelance',
            'preferred_locations' => 'required|array|min:1',
            'preferred_locations.*' => 'string|max:255',
            'salary_expectations' => 'nullable|string|max:255',
            'remote_preference' => 'boolean',
            'willing_to_relocate' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Auth::user()->student;
        $student->update([
            'preferred_industries' => json_encode($request->preferred_industries),
            'preferred_job_types' => json_encode($request->preferred_job_types),
            'preferred_locations' => json_encode($request->preferred_locations),
            'salary_expectations' => $request->salary_expectations,
            'remote_preference' => $request->remote_preference ?? false,
            'willing_to_relocate' => $request->willing_to_relocate ?? false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Career preferences updated successfully',
            'data' => [
                'student' => $student->fresh(),
                'next_step' => 5
            ]
        ]);
    }

    /**
     * Complete profile setup (Step 5)
     */
    public function completeProfile(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'resume_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'portfolio_url' => 'nullable|url',
            'social_links' => 'nullable|array',
            'bio' => 'nullable|string|max:1000',
            'profile_completed' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Auth::user()->student;
        
        // Handle resume upload
        if ($request->hasFile('resume')) {
            if ($student->resume_url) {
                Storage::delete('public/' . $student->resume_url);
            }
            $validator->validated()['resume_url'] = $request->file('resume')->store('students/resumes', 'public');
        }

        $student->update(array_merge($validator->validated(), [
            'profile_completed' => true,
            'profile_completed_at' => now()
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Profile completed successfully!',
            'data' => [
                'student' => $student->fresh(),
                'profile_completed' => true
            ]
        ]);
    }

    /**
     * Get available skills for assessment
     */
    public function getAvailableSkills(): JsonResponse
    {
        $skills = Skill::select('id', 'name', 'category', 'description')
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return response()->json([
            'success' => true,
            'data' => $skills
        ]);
    }

    /**
     * Get universities for selection
     */
    public function getUniversities(): JsonResponse
    {
        $universities = University::select('id', 'name', 'location', 'accreditation_status')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $universities
        ]);
    }

    /**
     * Calculate profile completion progress
     */
    private function calculateProfileProgress(Student $student): int
    {
        $steps = [
            'basic_info' => $this->hasBasicInfo($student),
            'academic_info' => $this->hasAcademicInfo($student),
            'skills_assessment' => $this->hasSkillsAssessment($student),
            'career_preferences' => $this->hasCareerPreferences($student),
            'profile_completion' => $student->profile_completed
        ];

        $completedSteps = count(array_filter($steps));
        return round(($completedSteps / count($steps)) * 100);
    }

    /**
     * Determine current wizard step
     */
    private function determineCurrentStep(Student $student): int
    {
        if (!$this->hasBasicInfo($student)) return 1;
        if (!$this->hasAcademicInfo($student)) return 2;
        if (!$this->hasSkillsAssessment($student)) return 3;
        if (!$this->hasCareerPreferences($student)) return 4;
        if (!$student->profile_completed) return 5;
        
        return 0; // Profile completed
    }

    /**
     * Get completed steps
     */
    private function getCompletedSteps(Student $student): array
    {
        return [
            'basic_info' => $this->hasBasicInfo($student),
            'academic_info' => $this->hasAcademicInfo($student),
            'skills_assessment' => $this->hasSkillsAssessment($student),
            'career_preferences' => $this->hasCareerPreferences($student),
            'profile_completion' => $student->profile_completed
        ];
    }

    /**
     * Check if student has basic info
     */
    private function hasBasicInfo(Student $student): bool
    {
        return !empty($student->phone) && 
               !empty($student->location) && 
               !empty($student->date_of_birth);
    }

    /**
     * Check if student has academic info
     */
    private function hasAcademicInfo(Student $student): bool
    {
        return !empty($student->university_id) && 
               !empty($student->graduation_year) && 
               !empty($student->degree_type) && 
               !empty($student->major);
    }

    /**
     * Check if student has skills assessment
     */
    private function hasSkillsAssessment(Student $student): bool
    {
        return $student->skills()->count() > 0;
    }

    /**
     * Check if student has career preferences
     */
    private function hasCareerPreferences(Student $student): bool
    {
        return !empty($student->preferred_industries) && 
               !empty($student->preferred_job_types) && 
               !empty($student->preferred_locations);
    }
} 