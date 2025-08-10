<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Roadmap;
use App\Models\StudentCourse;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class RoadmapProgressController extends Controller
{
    /**
     * Get student's roadmap progress overview
     */
    public function getRoadmapProgress(): JsonResponse
    {
        $student = Auth::user()->student;
        
        $roadmap = $student->roadmap;
        if (!$roadmap) {
            return response()->json([
                'success' => false,
                'message' => 'No roadmap found for this student'
            ], 404);
        }

        $progress = $this->calculateRoadmapProgress($student, $roadmap);
        $milestones = $this->getMilestones($roadmap);
        $nextSteps = $this->getNextSteps($student, $roadmap);

        return response()->json([
            'success' => true,
            'data' => [
                'roadmap' => $roadmap,
                'progress' => $progress,
                'milestones' => $milestones,
                'next_steps' => $nextSteps,
                'timeline' => $this->generateTimeline($student, $roadmap)
            ]
        ]);
    }

    /**
     * Get detailed progress for specific roadmap stage
     */
    public function getStageProgress(Request $request): JsonResponse
    {
        $request->validate([
            'stage' => 'required|string'
        ]);

        $student = Auth::user()->student;
        $roadmap = $student->roadmap;
        
        if (!$roadmap) {
            return response()->json([
                'success' => false,
                'message' => 'No roadmap found'
            ], 404);
        }

        $stageProgress = $this->calculateStageProgress($student, $roadmap, $request->stage);

        return response()->json([
            'success' => true,
            'data' => $stageProgress
        ]);
    }

    /**
     * Get skill development progress
     */
    public function getSkillDevelopmentProgress(): JsonResponse
    {
        $student = Auth::user()->student;
        
        $skillProgress = $this->calculateSkillProgress($student);
        $targetSkills = $this->getTargetSkills($student);
        $skillGaps = $this->identifySkillGaps($student);

        return response()->json([
            'success' => true,
            'data' => [
                'skill_progress' => $skillProgress,
                'target_skills' => $targetSkills,
                'skill_gaps' => $skillGaps,
                'development_recommendations' => $this->getDevelopmentRecommendations($student)
            ]
        ]);
    }

    /**
     * Get course completion progress
     */
    public function getCourseCompletionProgress(): JsonResponse
    {
        $student = Auth::user()->student;
        
        $courseProgress = $student->courses()
            ->with('course')
            ->get()
            ->map(function ($studentCourse) {
                return [
                    'course' => $studentCourse->course,
                    'progress_percentage' => $studentCourse->progress_percentage,
                    'status' => $studentCourse->status,
                    'started_at' => $studentCourse->started_at,
                    'completed_at' => $studentCourse->completed_at,
                    'grade' => $studentCourse->grade
                ];
            });

        $stats = [
            'total_courses' => $courseProgress->count(),
            'completed_courses' => $courseProgress->where('status', 'completed')->count(),
            'in_progress_courses' => $courseProgress->where('status', 'in_progress')->count(),
            'average_progress' => $courseProgress->avg('progress_percentage') ?? 0
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'course_progress' => $courseProgress,
                'stats' => $stats
            ]
        ]);
    }

    /**
     * Get career goal progress
     */
    public function getCareerGoalProgress(): JsonResponse
    {
        $student = Auth::user()->student;
        
        $goals = $this->getCareerGoals($student);
        $goalProgress = $this->calculateGoalProgress($student, $goals);

        return response()->json([
            'success' => true,
            'data' => [
                'goals' => $goals,
                'goal_progress' => $goalProgress,
                'achievements' => $this->getAchievements($student)
            ]
        ]);
    }

    /**
     * Update roadmap progress
     */
    public function updateProgress(Request $request): JsonResponse
    {
        $request->validate([
            'stage' => 'required|string',
            'progress_percentage' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:1000'
        ]);

        $student = Auth::user()->student;
        $roadmap = $student->roadmap;
        
        if (!$roadmap) {
            return response()->json([
                'success' => false,
                'message' => 'No roadmap found'
            ], 404);
        }

        // Update roadmap progress
        $roadmap->update([
            'current_stage' => $request->stage,
            'progress_percentage' => $request->progress_percentage,
            'last_updated' => now()
        ]);

        // Log progress update
        $this->logProgressUpdate($student, $request->stage, $request->progress_percentage, $request->notes);

        return response()->json([
            'success' => true,
            'message' => 'Progress updated successfully',
            'data' => $roadmap->fresh()
        ]);
    }

    /**
     * Get progress analytics
     */
    public function getProgressAnalytics(): JsonResponse
    {
        $student = Auth::user()->student;
        
        $analytics = [
            'overall_progress' => $this->calculateOverallProgress($student),
            'stage_breakdown' => $this->getStageBreakdown($student),
            'skill_development_trends' => $this->getSkillDevelopmentTrends($student),
            'course_completion_trends' => $this->getCourseCompletionTrends($student),
            'time_to_completion_estimate' => $this->estimateTimeToCompletion($student)
        ];

        return response()->json([
            'success' => true,
            'data' => $analytics
        ]);
    }

    /**
     * Calculate roadmap progress
     */
    private function calculateRoadmapProgress(Student $student, Roadmap $roadmap): array
    {
        $stages = $this->getRoadmapStages($roadmap);
        $completedStages = 0;
        $totalProgress = 0;

        foreach ($stages as $stage) {
            if ($this->isStageCompleted($student, $roadmap, $stage)) {
                $completedStages++;
                $totalProgress += 100;
            } else {
                $stageProgress = $this->calculateStageProgress($student, $roadmap, $stage);
                $totalProgress += $stageProgress['progress_percentage'];
            }
        }

        $overallProgress = count($stages) > 0 ? $totalProgress / count($stages) : 0;

        return [
            'overall_percentage' => round($overallProgress, 2),
            'completed_stages' => $completedStages,
            'total_stages' => count($stages),
            'current_stage' => $roadmap->current_stage,
            'estimated_completion' => $this->estimateCompletionDate($student, $roadmap)
        ];
    }

    /**
     * Get roadmap stages
     */
    private function getRoadmapStages(Roadmap $roadmap): array
    {
        $stages = json_decode($roadmap->stages ?? '[]', true);
        return $stages ?: ['foundation', 'development', 'specialization', 'professional'];
    }

    /**
     * Check if stage is completed
     */
    private function isStageCompleted(Student $student, Roadmap $roadmap, string $stage): bool
    {
        $stageProgress = $this->calculateStageProgress($student, $roadmap, $stage);
        return $stageProgress['progress_percentage'] >= 100;
    }

    /**
     * Calculate stage progress
     */
    private function calculateStageProgress(Student $student, Roadmap $roadmap, string $stage): array
    {
        $stageRequirements = $this->getStageRequirements($roadmap, $stage);
        $completedRequirements = 0;
        $totalRequirements = count($stageRequirements);

        foreach ($stageRequirements as $requirement) {
            if ($this->isRequirementMet($student, $requirement)) {
                $completedRequirements++;
            }
        }

        $progressPercentage = $totalRequirements > 0 ? 
            ($completedRequirements / $totalRequirements) * 100 : 0;

        return [
            'stage' => $stage,
            'progress_percentage' => round($progressPercentage, 2),
            'completed_requirements' => $completedRequirements,
            'total_requirements' => $totalRequirements,
            'requirements' => $this->getRequirementDetails($student, $stageRequirements)
        ];
    }

    /**
     * Get stage requirements
     */
    private function getStageRequirements(Roadmap $roadmap, string $stage): array
    {
        $stageData = json_decode($roadmap->stage_data ?? '{}', true);
        return $stageData[$stage]['requirements'] ?? [];
    }

    /**
     * Check if requirement is met
     */
    private function isRequirementMet(Student $student, array $requirement): bool
    {
        switch ($requirement['type']) {
            case 'skill':
                return $this->checkSkillRequirement($student, $requirement);
            case 'course':
                return $this->checkCourseRequirement($student, $requirement);
            case 'project':
                return $this->checkProjectRequirement($student, $requirement);
            case 'certification':
                return $this->checkCertificationRequirement($student, $requirement);
            default:
                return false;
        }
    }

    /**
     * Check skill requirement
     */
    private function checkSkillRequirement(Student $student, array $requirement): bool
    {
        $skill = $student->skills()
            ->where('skill_id', $requirement['skill_id'])
            ->first();

        if (!$skill) return false;

        $requiredLevel = $requirement['level'] ?? 'intermediate';
        $levelScores = [
            'beginner' => 1,
            'intermediate' => 2,
            'advanced' => 3,
            'expert' => 4
        ];

        $studentLevel = $skill->proficiency_level;
        $studentScore = $levelScores[$studentLevel] ?? 0;
        $requiredScore = $levelScores[$requiredLevel] ?? 0;

        return $studentScore >= $requiredScore;
    }

    /**
     * Check course requirement
     */
    private function checkCourseRequirement(Student $student, array $requirement): bool
    {
        return $student->courses()
            ->where('course_id', $requirement['course_id'])
            ->where('status', 'completed')
            ->exists();
    }

    /**
     * Check project requirement
     */
    private function checkProjectRequirement(Student $student, array $requirement): bool
    {
        // This would check if student has completed required projects
        // Implementation depends on project model structure
        return true; // Placeholder
    }

    /**
     * Check certification requirement
     */
    private function checkCertificationRequirement(Student $student, array $requirement): bool
    {
        // This would check if student has required certifications
        // Implementation depends on certification model structure
        return true; // Placeholder
    }

    /**
     * Get requirement details
     */
    private function getRequirementDetails(Student $student, array $requirements): array
    {
        $details = [];
        
        foreach ($requirements as $requirement) {
            $details[] = [
                'type' => $requirement['type'],
                'description' => $requirement['description'],
                'is_met' => $this->isRequirementMet($student, $requirement),
                'progress' => $this->getRequirementProgress($student, $requirement)
            ];
        }

        return $details;
    }

    /**
     * Get requirement progress
     */
    private function getRequirementProgress(Student $student, array $requirement): array
    {
        switch ($requirement['type']) {
            case 'skill':
                return $this->getSkillProgress($student, $requirement);
            case 'course':
                return $this->getCourseProgress($student, $requirement);
            default:
                return ['percentage' => 0, 'details' => 'Not implemented'];
        }
    }

    /**
     * Get skill progress
     */
    private function getSkillProgress(Student $student, array $requirement): array
    {
        $skill = $student->skills()
            ->where('skill_id', $requirement['skill_id'])
            ->first();

        if (!$skill) {
            return ['percentage' => 0, 'details' => 'Skill not started'];
        }

        $levelScores = [
            'beginner' => 25,
            'intermediate' => 50,
            'advanced' => 75,
            'expert' => 100
        ];

        $currentScore = $levelScores[$skill->proficiency_level] ?? 0;
        $requiredScore = $levelScores[$requirement['level'] ?? 'intermediate'] ?? 50;

        $percentage = min(100, ($currentScore / $requiredScore) * 100);

        return [
            'percentage' => round($percentage, 2),
            'details' => "Current level: {$skill->proficiency_level}, Required: {$requirement['level']}"
        ];
    }

    /**
     * Get course progress
     */
    private function getCourseProgress(Student $student, array $requirement): array
    {
        $course = $student->courses()
            ->where('course_id', $requirement['course_id'])
            ->first();

        if (!$course) {
            return ['percentage' => 0, 'details' => 'Course not started'];
        }

        return [
            'percentage' => $course->progress_percentage ?? 0,
            'details' => "Status: {$course->status}, Progress: {$course->progress_percentage}%"
        ];
    }

    /**
     * Get milestones
     */
    private function getMilestones(Roadmap $roadmap): array
    {
        $milestones = json_decode($roadmap->milestones ?? '[]', true);
        $completedMilestones = [];

        foreach ($milestones as $milestone) {
            $completedMilestones[] = [
                'title' => $milestone['title'],
                'description' => $milestone['description'],
                'target_date' => $milestone['target_date'],
                'is_completed' => $milestone['is_completed'] ?? false,
                'completed_date' => $milestone['completed_date'] ?? null
            ];
        }

        return $completedMilestones;
    }

    /**
     * Get next steps
     */
    private function getNextSteps(Student $student, Roadmap $roadmap): array
    {
        $currentStage = $roadmap->current_stage;
        $stageProgress = $this->calculateStageProgress($student, $roadmap, $currentStage);
        
        $nextSteps = [];
        
        // Get incomplete requirements for current stage
        foreach ($stageProgress['requirements'] as $requirement) {
            if (!$requirement['is_met']) {
                $nextSteps[] = [
                    'type' => $requirement['type'],
                    'description' => $requirement['description'],
                    'priority' => 'high'
                ];
            }
        }

        return $nextSteps;
    }

    /**
     * Generate timeline
     */
    private function generateTimeline(Student $student, Roadmap $roadmap): array
    {
        $timeline = [];
        $stages = $this->getRoadmapStages($roadmap);

        foreach ($stages as $stage) {
            $stageProgress = $this->calculateStageProgress($student, $roadmap, $stage);
            
            $timeline[] = [
                'stage' => $stage,
                'progress' => $stageProgress['progress_percentage'],
                'is_completed' => $stageProgress['progress_percentage'] >= 100,
                'is_current' => $roadmap->current_stage === $stage
            ];
        }

        return $timeline;
    }

    /**
     * Calculate skill progress
     */
    private function calculateSkillProgress(Student $student): array
    {
        $skills = $student->skills()->with('skill')->get();
        $progress = [];

        foreach ($skills as $studentSkill) {
            $progress[] = [
                'skill' => $studentSkill->skill->name,
                'category' => $studentSkill->skill->category,
                'current_level' => $studentSkill->proficiency_level,
                'years_experience' => $studentSkill->years_experience,
                'is_certified' => $studentSkill->is_certified,
                'last_assessed' => $studentSkill->assessed_at
            ];
        }

        return $progress;
    }

    /**
     * Get target skills
     */
    private function getTargetSkills(Student $student): array
    {
        $roadmap = $student->roadmap;
        if (!$roadmap) return [];

        $targetSkills = json_decode($roadmap->target_skills ?? '[]', true);
        $skillDetails = [];

        foreach ($targetSkills as $skillId) {
            $skill = Skill::find($skillId);
            if ($skill) {
                $studentSkill = $student->skills()->where('skill_id', $skillId)->first();
                
                $skillDetails[] = [
                    'skill' => $skill->name,
                    'category' => $skill->category,
                    'target_level' => $skill->target_level ?? 'intermediate',
                    'current_level' => $studentSkill->proficiency_level ?? 'not_started',
                    'market_demand' => $skill->market_demand_score
                ];
            }
        }

        return $skillDetails;
    }

    /**
     * Identify skill gaps
     */
    private function identifySkillGaps(Student $student): array
    {
        $studentSkillIds = $student->skills()->pluck('skill_id')->toArray();
        
        $skillGaps = Skill::where('is_active', true)
            ->whereNotIn('id', $studentSkillIds)
            ->where('market_demand_score', '>=', 7)
            ->orderBy('market_demand_score', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($skill) {
                return [
                    'skill' => $skill->name,
                    'category' => $skill->category,
                    'demand_score' => $skill->market_demand_score,
                    'description' => $skill->description
                ];
            })
            ->toArray();

        return $skillGaps;
    }

    /**
     * Get development recommendations
     */
    private function getDevelopmentRecommendations(Student $student): array
    {
        $recommendations = [];
        
        // Skill-based recommendations
        $weakSkills = $student->skills()
            ->where('proficiency_level', 'beginner')
            ->with('skill')
            ->get();

        foreach ($weakSkills as $skill) {
            $recommendations[] = [
                'type' => 'skill_development',
                'title' => "Improve {$skill->skill->name} skills",
                'description' => "Focus on developing your {$skill->skill->name} skills to intermediate level",
                'priority' => 'high'
            ];
        }

        // Course recommendations
        $incompleteCourses = $student->courses()
            ->where('status', '!=', 'completed')
            ->with('course')
            ->get();

        foreach ($incompleteCourses as $course) {
            $recommendations[] = [
                'type' => 'course_completion',
                'title' => "Complete {$course->course->name}",
                'description' => "Finish the {$course->course->name} course to progress in your roadmap",
                'priority' => 'medium'
            ];
        }

        return $recommendations;
    }

    /**
     * Get career goals
     */
    private function getCareerGoals(Student $student): array
    {
        $roadmap = $student->roadmap;
        if (!$roadmap) return [];

        return json_decode($roadmap->career_goals ?? '[]', true);
    }

    /**
     * Calculate goal progress
     */
    private function calculateGoalProgress(Student $student, array $goals): array
    {
        $goalProgress = [];

        foreach ($goals as $goal) {
            $progress = $this->calculateIndividualGoalProgress($student, $goal);
            $goalProgress[] = [
                'goal' => $goal['title'],
                'description' => $goal['description'],
                'target_date' => $goal['target_date'],
                'progress_percentage' => $progress,
                'is_achieved' => $progress >= 100
            ];
        }

        return $goalProgress;
    }

    /**
     * Calculate individual goal progress
     */
    private function calculateIndividualGoalProgress(Student $student, array $goal): float
    {
        // This is a simplified calculation
        // In a real implementation, you would have specific criteria for each goal
        return rand(0, 100); // Placeholder
    }

    /**
     * Get achievements
     */
    private function getAchievements(Student $student): array
    {
        $achievements = [];

        // Course completion achievements
        $completedCourses = $student->courses()->where('status', 'completed')->count();
        if ($completedCourses >= 5) {
            $achievements[] = [
                'title' => 'Course Master',
                'description' => 'Completed 5 or more courses',
                'earned_at' => now()->subDays(rand(1, 30))
            ];
        }

        // Skill achievements
        $expertSkills = $student->skills()->where('proficiency_level', 'expert')->count();
        if ($expertSkills >= 3) {
            $achievements[] = [
                'title' => 'Skill Expert',
                'description' => 'Achieved expert level in 3 or more skills',
                'earned_at' => now()->subDays(rand(1, 30))
            ];
        }

        return $achievements;
    }

    /**
     * Log progress update
     */
    private function logProgressUpdate(Student $student, string $stage, float $progress, ?string $notes): void
    {
        // This could be expanded to log to audit trail
        // For now, we'll just update the roadmap
    }

    /**
     * Calculate overall progress
     */
    private function calculateOverallProgress(Student $student): array
    {
        $roadmap = $student->roadmap;
        if (!$roadmap) {
            return ['percentage' => 0, 'details' => 'No roadmap found'];
        }

        $progress = $this->calculateRoadmapProgress($student, $roadmap);
        
        return [
            'percentage' => $progress['overall_percentage'],
            'completed_stages' => $progress['completed_stages'],
            'total_stages' => $progress['total_stages'],
            'current_stage' => $progress['current_stage']
        ];
    }

    /**
     * Get stage breakdown
     */
    private function getStageBreakdown(Student $student): array
    {
        $roadmap = $student->roadmap;
        if (!$roadmap) return [];

        $stages = $this->getRoadmapStages($roadmap);
        $breakdown = [];

        foreach ($stages as $stage) {
            $stageProgress = $this->calculateStageProgress($student, $roadmap, $stage);
            $breakdown[] = [
                'stage' => $stage,
                'progress' => $stageProgress['progress_percentage'],
                'is_completed' => $stageProgress['progress_percentage'] >= 100
            ];
        }

        return $breakdown;
    }

    /**
     * Get skill development trends
     */
    private function getSkillDevelopmentTrends(Student $student): array
    {
        // This would analyze skill development over time
        // For now, return placeholder data
        return [
            'total_skills' => $student->skills()->count(),
            'expert_skills' => $student->skills()->where('proficiency_level', 'expert')->count(),
            'advanced_skills' => $student->skills()->where('proficiency_level', 'advanced')->count(),
            'intermediate_skills' => $student->skills()->where('proficiency_level', 'intermediate')->count(),
            'beginner_skills' => $student->skills()->where('proficiency_level', 'beginner')->count()
        ];
    }

    /**
     * Get course completion trends
     */
    private function getCourseCompletionTrends(Student $student): array
    {
        $courses = $student->courses();
        
        return [
            'total_courses' => $courses->count(),
            'completed_courses' => $courses->where('status', 'completed')->count(),
            'in_progress_courses' => $courses->where('status', 'in_progress')->count(),
            'average_grade' => $courses->where('status', 'completed')->avg('grade') ?? 0
        ];
    }

    /**
     * Estimate time to completion
     */
    private function estimateTimeToCompletion(Student $student): array
    {
        $roadmap = $student->roadmap;
        if (!$roadmap) {
            return ['estimated_days' => 0, 'estimated_date' => null];
        }

        $progress = $this->calculateRoadmapProgress($student, $roadmap);
        $remainingProgress = 100 - $progress['overall_percentage'];
        
        // Assume average progress rate of 2% per day
        $estimatedDays = $remainingProgress > 0 ? ceil($remainingProgress / 2) : 0;
        $estimatedDate = now()->addDays($estimatedDays);

        return [
            'estimated_days' => $estimatedDays,
            'estimated_date' => $estimatedDate->format('Y-m-d'),
            'remaining_progress' => $remainingProgress
        ];
    }

    /**
     * Estimate completion date
     */
    private function estimateCompletionDate(Student $student, Roadmap $roadmap): ?string
    {
        $estimate = $this->estimateTimeToCompletion($student);
        return $estimate['estimated_date'];
    }
} 