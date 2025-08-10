<?php

namespace App\Http\Controllers;

use App\Models\{Skill, Student, StudentSkill};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Validator, DB};

class SkillAssessmentController extends Controller
{
    /**
     * Get available skill assessments
     */
    public function getAvailableAssessments(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $category = $request->get('category');
            $difficulty = $request->get('difficulty');

            $query = Skill::where('is_active', true)
                ->where('has_assessment', true);

            if ($category) {
                $query->where('category', $category);
            }

            if ($difficulty) {
                $query->where('difficulty_level', $difficulty);
            }

            $assessments = $query->select([
                'id', 'name', 'category', 'difficulty_level', 
                'assessment_duration', 'question_count', 'passing_score'
            ])->get();

            return response()->json([
                'success' => true,
                'data' => $assessments,
                'message' => 'Available assessments retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve available assessments',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Start a skill assessment
     */
    public function startAssessment(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'skill_id' => 'required|exists:skills,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $skillId = $request->skill_id;

            // Check if skill has assessment
            $skill = Skill::find($skillId);
            if (!$skill->has_assessment) {
                return response()->json([
                    'success' => false,
                    'message' => 'This skill does not have an assessment available'
                ], 400);
            }

            // Check if student already has a recent assessment for this skill
            $recentAssessment = StudentSkill::where('student_id', $user->student->id)
                ->where('skill_id', $skillId)
                ->where('assessment_completed_at', '>=', now()->subDays(30))
                ->first();

            if ($recentAssessment) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already completed an assessment for this skill recently'
                ], 400);
            }

            // Create assessment session
            $assessmentSession = [
                'session_id' => uniqid('assessment_'),
                'skill_id' => $skillId,
                'student_id' => $user->student->id,
                'started_at' => now(),
                'duration' => $skill->assessment_duration,
                'question_count' => $skill->question_count,
                'passing_score' => $skill->passing_score
            ];

            // Store session in cache for 2 hours
            cache()->put("assessment_session_{$assessmentSession['session_id']}", $assessmentSession, 7200);

            return response()->json([
                'success' => true,
                'data' => $assessmentSession,
                'message' => 'Assessment started successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to start assessment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get assessment questions
     */
    public function getAssessmentQuestions(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'session_id' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $sessionId = $request->session_id;
            $session = cache()->get("assessment_session_{$sessionId}");

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'message' => 'Assessment session not found or expired'
                ], 404);
            }

            // Generate questions for the skill (simplified for demo)
            $questions = $this->generateQuestionsForSkill($session['skill_id'], $session['question_count']);

            return response()->json([
                'success' => true,
                'data' => [
                    'session_id' => $sessionId,
                    'questions' => $questions,
                    'total_questions' => count($questions),
                    'time_limit' => $session['duration']
                ],
                'message' => 'Assessment questions retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve assessment questions',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit an answer
     */
    public function submitAnswer(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'session_id' => 'required|string',
                'question_id' => 'required|integer',
                'answer' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $sessionId = $request->session_id;
            $session = cache()->get("assessment_session_{$sessionId}");

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'message' => 'Assessment session not found or expired'
                ], 404);
            }

            // Store answer in session
            $answers = cache()->get("assessment_answers_{$sessionId}", []);
            $answers[$request->question_id] = $request->answer;
            cache()->put("assessment_answers_{$sessionId}", $answers, 7200);

            return response()->json([
                'success' => true,
                'message' => 'Answer submitted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit answer',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Complete assessment
     */
    public function completeAssessment(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'session_id' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $sessionId = $request->session_id;
            $session = cache()->get("assessment_session_{$sessionId}");
            $answers = cache()->get("assessment_answers_{$sessionId}", []);

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'message' => 'Assessment session not found or expired'
                ], 404);
            }

            // Calculate score
            $score = $this->calculateAssessmentScore($session['skill_id'], $answers);
            $passed = $score >= $session['passing_score'];

            // Update student skill
            $user = $request->user();
            StudentSkill::updateOrCreate(
                [
                    'student_id' => $user->student->id,
                    'skill_id' => $session['skill_id']
                ],
                [
                    'proficiency_level' => $this->determineProficiencyLevel($score),
                    'assessment_score' => $score,
                    'assessment_completed_at' => now(),
                    'verified' => $passed,
                    'verified_at' => $passed ? now() : null
                ]
            );

            // Clean up cache
            cache()->forget("assessment_session_{$sessionId}");
            cache()->forget("assessment_answers_{$sessionId}");

            return response()->json([
                'success' => true,
                'data' => [
                    'score' => $score,
                    'passed' => $passed,
                    'proficiency_level' => $this->determineProficiencyLevel($score),
                    'total_questions' => $session['question_count'],
                    'answered_questions' => count($answers)
                ],
                'message' => 'Assessment completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete assessment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get assessment results
     */
    public function getAssessmentResults(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $skillId = $request->get('skill_id');

            $query = StudentSkill::where('student_id', $user->student->id)
                ->whereNotNull('assessment_completed_at')
                ->with('skill');

            if ($skillId) {
                $query->where('skill_id', $skillId);
            }

            $results = $query->orderBy('assessment_completed_at', 'desc')
                ->get(['skill_id', 'assessment_score', 'proficiency_level', 'assessment_completed_at', 'verified']);

            return response()->json([
                'success' => true,
                'data' => $results,
                'message' => 'Assessment results retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve assessment results',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get detailed assessment result
     */
    public function getDetailedResult(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'skill_id' => 'required|exists:skills,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $skillId = $request->skill_id;

            $result = StudentSkill::where('student_id', $user->student->id)
                ->where('skill_id', $skillId)
                ->whereNotNull('assessment_completed_at')
                ->with('skill')
                ->first();

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'No assessment result found for this skill'
                ], 404);
            }

            $detailedResult = [
                'skill' => $result->skill,
                'score' => $result->assessment_score,
                'proficiency_level' => $result->proficiency_level,
                'completed_at' => $result->assessment_completed_at,
                'verified' => $result->verified,
                'verified_at' => $result->verified_at,
                'improvement_suggestions' => $this->getImprovementSuggestions($result->assessment_score, $result->skill)
            ];

            return response()->json([
                'success' => true,
                'data' => $detailedResult,
                'message' => 'Detailed result retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve detailed result',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get skill recommendations based on assessment results
     */
    public function getSkillRecommendations(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $limit = $request->get('limit', 5);

            // Get skills where student has low proficiency or hasn't been assessed
            $studentSkills = StudentSkill::where('student_id', $user->student->id)
                ->where(function ($query) {
                    $query->where('proficiency_level', 'beginner')
                          ->orWhereNull('assessment_completed_at');
                })
                ->with('skill')
                ->get();

            $recommendations = [];

            foreach ($studentSkills as $studentSkill) {
                $recommendations[] = [
                    'skill' => $studentSkill->skill,
                    'current_level' => $studentSkill->proficiency_level ?? 'not_assessed',
                    'recommended_action' => $this->getRecommendedAction($studentSkill),
                    'priority' => $this->calculatePriority($studentSkill)
                ];
            }

            // Sort by priority and limit
            usort($recommendations, function ($a, $b) {
                return $b['priority'] <=> $a['priority'];
            });

            $recommendations = array_slice($recommendations, 0, $limit);

            return response()->json([
                'success' => true,
                'data' => $recommendations,
                'message' => 'Skill recommendations retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve skill recommendations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Helper methods
    private function generateQuestionsForSkill(int $skillId, int $count): array
    {
        // Simplified question generation for demo
        $questions = [];
        for ($i = 1; $i <= $count; $i++) {
            $questions[] = [
                'id' => $i,
                'question' => "Sample question {$i} for skill assessment",
                'options' => [
                    'A' => 'Option A',
                    'B' => 'Option B',
                    'C' => 'Option C',
                    'D' => 'Option D'
                ],
                'correct_answer' => 'A'
            ];
        }
        return $questions;
    }

    private function calculateAssessmentScore(int $skillId, array $answers): int
    {
        // Simplified scoring for demo
        $correctAnswers = 0;
        foreach ($answers as $questionId => $answer) {
            if ($answer === 'A') { // Assuming A is always correct for demo
                $correctAnswers++;
            }
        }
        
        return count($answers) > 0 ? round(($correctAnswers / count($answers)) * 100) : 0;
    }

    private function determineProficiencyLevel(int $score): string
    {
        if ($score >= 90) return 'expert';
        if ($score >= 75) return 'advanced';
        if ($score >= 60) return 'intermediate';
        return 'beginner';
    }

    private function getImprovementSuggestions(int $score, Skill $skill): array
    {
        $suggestions = [];
        
        if ($score < 60) {
            $suggestions[] = "Focus on fundamental concepts of {$skill->name}";
            $suggestions[] = "Complete beginner-level courses";
        } elseif ($score < 75) {
            $suggestions[] = "Practice intermediate-level exercises";
            $suggestions[] = "Work on real-world projects";
        } elseif ($score < 90) {
            $suggestions[] = "Explore advanced topics in {$skill->name}";
            $suggestions[] = "Contribute to open-source projects";
        }

        return $suggestions;
    }

    private function getRecommendedAction(StudentSkill $studentSkill): string
    {
        if (!$studentSkill->assessment_completed_at) {
            return 'Take assessment to evaluate current level';
        }
        
        if ($studentSkill->proficiency_level === 'beginner') {
            return 'Focus on foundational learning';
        }
        
        return 'Continue practicing and building projects';
    }

    private function calculatePriority(StudentSkill $studentSkill): int
    {
        $priority = 0;
        
        // Higher priority for skills with high market demand
        if ($studentSkill->skill->market_demand_score >= 8) {
            $priority += 10;
        }
        
        // Higher priority for unassessed skills
        if (!$studentSkill->assessment_completed_at) {
            $priority += 5;
        }
        
        // Higher priority for beginner level
        if ($studentSkill->proficiency_level === 'beginner') {
            $priority += 3;
        }
        
        return $priority;
    }
} 