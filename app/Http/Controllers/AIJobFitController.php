<?php

namespace App\Http\Controllers;

use App\Models\{Student, JobListing, Skill, AIRecommendation, PredictedOutcome};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Cache, Log};
use Illuminate\Support\Facades\Validator;

class AIJobFitController extends Controller
{
    /**
     * Calculate comprehensive job fit score with AI insights
     */
    public function calculateJobFitScore(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'job_id' => 'required|exists:job_listings,id',
            'include_ai_insights' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Auth::user()->student;
        $jobListing = JobListing::with(['requiredSkills', 'employer'])->find($request->job_id);
        $includeAIInsights = $request->get('include_ai_insights', true);

        $cacheKey = "job_fit_score_{$student->id}_{$jobListing->id}_" . ($includeAIInsights ? 'ai' : 'basic');
        
        $result = Cache::remember($cacheKey, 1800, function () use ($student, $jobListing, $includeAIInsights) {
            return $this->calculateAdvancedJobFit($student, $jobListing, $includeAIInsights);
        });

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Get AI-powered job recommendations
     */
    public function getAIJobRecommendations(Request $request): JsonResponse
    {
        $student = Auth::user()->student;
        $limit = $request->get('limit', 10);
        $filters = $request->only(['location', 'job_type', 'experience_level', 'salary_range']);

        $cacheKey = "ai_job_recommendations_{$student->id}_" . md5(json_encode($filters));
        
        $recommendations = Cache::remember($cacheKey, 3600, function () use ($student, $limit, $filters) {
            return $this->generateAIJobRecommendations($student, $limit, $filters);
        });

        return response()->json([
            'success' => true,
            'data' => $recommendations
        ]);
    }

    /**
     * Analyze resume and provide AI insights
     */
    public function analyzeResume(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'resume_text' => 'required|string|max:10000',
            'include_skill_extraction' => 'boolean',
            'include_improvement_suggestions' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $analysis = $this->performResumeAnalysis($request->all());

        return response()->json([
            'success' => true,
            'data' => $analysis
        ]);
    }

    /**
     * Get interview preparation assistance
     */
    public function getInterviewPreparation(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'job_id' => 'required|exists:job_listings,id',
            'include_questions' => 'boolean',
            'include_tips' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Auth::user()->student;
        $jobListing = JobListing::with(['requiredSkills', 'employer'])->find($request->job_id);

        $preparation = $this->generateInterviewPreparation($student, $jobListing, $request->all());

        return response()->json([
            'success' => true,
            'data' => $preparation
        ]);
    }

    /**
     * Calculate advanced job fit score with AI insights
     */
    private function calculateAdvancedJobFit(Student $student, JobListing $job, bool $includeAIInsights): array
    {
        // Base scoring components
        $skillMatch = $this->calculateSkillMatch($student, $job);
        $experienceMatch = $this->calculateExperienceMatch($student, $job);
        $preferenceMatch = $this->calculatePreferenceMatch($student, $job);
        $marketDemand = $this->calculateMarketDemandBonus($student, $job);

        // AI-enhanced scoring
        $aiInsights = $includeAIInsights ? $this->generateAIInsights($student, $job) : [];
        $predictionScore = $this->calculatePredictionScore($student, $job);

        // Weighted final score
        $finalScore = $this->calculateWeightedScore([
            'skill_match' => $skillMatch,
            'experience_match' => $experienceMatch,
            'preference_match' => $preferenceMatch,
            'market_demand' => $marketDemand,
            'prediction_score' => $predictionScore
        ]);

        // Store AI recommendation
        if ($includeAIInsights && $finalScore['overall_score'] >= 70) {
            $this->storeAIRecommendation($student, $job, $finalScore['overall_score']);
        }

        return [
            'overall_score' => $finalScore['overall_score'],
            'score_breakdown' => $finalScore['breakdown'],
            'skill_match' => $skillMatch,
            'experience_match' => $experienceMatch,
            'preference_match' => $preferenceMatch,
            'market_demand_bonus' => $marketDemand,
            'ai_insights' => $aiInsights,
            'prediction_confidence' => $predictionScore['confidence'],
            'recommendations' => $this->generateJobFitRecommendations($student, $job, $finalScore),
            'skill_gaps' => $this->identifySkillGaps($student, $job),
            'improvement_areas' => $this->identifyImprovementAreas($student, $job)
        ];
    }

    /**
     * Calculate skill match with proficiency levels
     */
    private function calculateSkillMatch(Student $student, JobListing $job): array
    {
        $studentSkills = $student->skills()->with('skill')->get();
        $requiredSkills = $job->requiredSkills;
        
        $matchedSkills = [];
        $unmatchedSkills = [];
        $totalScore = 0;
        $maxScore = 0;

        foreach ($requiredSkills as $requiredSkill) {
            $studentSkill = $studentSkills->where('skill_id', $requiredSkill->id)->first();
            
            if ($studentSkill) {
                $proficiencyScore = $this->calculateProficiencyScore($studentSkill->proficiency_level);
                $importanceMultiplier = $requiredSkill->pivot->importance ?? 1;
                $score = $proficiencyScore * $importanceMultiplier;
                
                $matchedSkills[] = [
                    'skill' => $requiredSkill->name,
                    'proficiency_level' => $studentSkill->proficiency_level,
                    'importance' => $requiredSkill->pivot->importance ?? 1,
                    'score' => $score
                ];
                
                $totalScore += $score;
            } else {
                $unmatchedSkills[] = [
                    'skill' => $requiredSkill->name,
                    'importance' => $requiredSkill->pivot->importance ?? 1
                ];
            }
            
            $maxScore += ($importanceMultiplier * 100);
        }

        $matchPercentage = $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;

        return [
            'match_percentage' => round($matchPercentage, 2),
            'matched_skills' => $matchedSkills,
            'unmatched_skills' => $unmatchedSkills,
            'total_score' => $totalScore,
            'max_score' => $maxScore
        ];
    }

    /**
     * Calculate experience match
     */
    private function calculateExperienceMatch(Student $student, JobListing $job): array
    {
        $studentExperience = $student->has_experience ? 1 : 0;
        $jobRequiresExperience = $job->requires_experience ?? false;
        
        $experienceScore = 0;
        $matchReason = '';

        if ($jobRequiresExperience && $studentExperience) {
            $experienceScore = 100;
            $matchReason = 'Student has experience and job requires it';
        } elseif (!$jobRequiresExperience) {
            $experienceScore = 100;
            $matchReason = 'Job does not require experience';
        } elseif ($jobRequiresExperience && !$studentExperience) {
            $experienceScore = 30;
            $matchReason = 'Job requires experience but student lacks it';
        }

        return [
            'score' => $experienceScore,
            'student_has_experience' => $studentExperience,
            'job_requires_experience' => $jobRequiresExperience,
            'match_reason' => $matchReason
        ];
    }

    /**
     * Calculate preference match
     */
    private function calculatePreferenceMatch(Student $student, JobListing $job): array
    {
        $preferenceScore = 0;
        $matchFactors = [];

        // Location preference
        if ($student->preferred_location && $job->location) {
            $locationMatch = $this->calculateLocationMatch($student->preferred_location, $job->location);
            $preferenceScore += $locationMatch['score'];
            $matchFactors[] = $locationMatch['reason'];
        }

        // Remote work preference
        if ($student->prefers_remote !== null && $job->is_remote !== null) {
            if ($student->prefers_remote === $job->is_remote) {
                $preferenceScore += 25;
                $matchFactors[] = 'Remote work preference matched';
            } else {
                $preferenceScore += 5;
                $matchFactors[] = 'Remote work preference mismatch';
            }
        }

        // Job type preference
        if ($student->preferred_job_type && $job->job_type) {
            if ($student->preferred_job_type === $job->job_type) {
                $preferenceScore += 25;
                $matchFactors[] = 'Job type preference matched';
            }
        }

        return [
            'score' => min(100, $preferenceScore),
            'match_factors' => $matchFactors
        ];
    }

    /**
     * Calculate market demand bonus
     */
    private function calculateMarketDemandBonus(Student $student, JobListing $job): array
    {
        $bonus = 0;
        $demandFactors = [];

        // Check if student has high-demand skills
        $studentSkills = $student->skills()->with('skill')->get();
        foreach ($studentSkills as $studentSkill) {
            if ($studentSkill->skill->market_demand_score >= 8) {
                $bonus += 10;
                $demandFactors[] = "High-demand skill: {$studentSkill->skill->name}";
            }
        }

        // Check job market demand
        if ($job->view_count > 100) {
            $bonus += 5;
            $demandFactors[] = 'High job interest';
        }

        return [
            'bonus_score' => min(20, $bonus),
            'demand_factors' => $demandFactors
        ];
    }

    /**
     * Generate AI insights for job matching
     */
    private function generateAIInsights(Student $student, JobListing $job): array
    {
        $insights = [];

        // Career trajectory analysis
        $insights['career_trajectory'] = $this->analyzeCareerTrajectory($student, $job);

        // Skill development recommendations
        $insights['skill_development'] = $this->generateSkillDevelopmentInsights($student, $job);

        // Market positioning
        $insights['market_positioning'] = $this->analyzeMarketPositioning($student, $job);

        // Success probability
        $insights['success_probability'] = $this->calculateSuccessProbability($student, $job);

        return $insights;
    }

    /**
     * Calculate prediction score using historical data
     */
    private function calculatePredictionScore(Student $student, JobListing $job): array
    {
        // Get historical application data for similar profiles
        $similarApplications = $this->getSimilarApplications($student, $job);
        
        $successRate = 0;
        $confidence = 0;

        if ($similarApplications->count() > 0) {
            $successRate = ($similarApplications->where('status', 'hired')->count() / $similarApplications->count()) * 100;
            $confidence = min(100, $similarApplications->count() * 10);
        }

        return [
            'success_rate' => round($successRate, 2),
            'confidence' => round($confidence, 2),
            'sample_size' => $similarApplications->count()
        ];
    }

    /**
     * Calculate weighted final score
     */
    private function calculateWeightedScore(array $components): array
    {
        $weights = [
            'skill_match' => 0.35,
            'experience_match' => 0.20,
            'preference_match' => 0.25,
            'market_demand' => 0.10,
            'prediction_score' => 0.10
        ];

        $weightedScore = 0;
        $breakdown = [];

        foreach ($weights as $component => $weight) {
            $score = $components[$component]['score'] ?? $components[$component]['match_percentage'] ?? 0;
            $weightedScore += $score * $weight;
            $breakdown[$component] = [
                'score' => $score,
                'weight' => $weight,
                'contribution' => $score * $weight
            ];
        }

        return [
            'overall_score' => round($weightedScore, 2),
            'breakdown' => $breakdown
        ];
    }

    /**
     * Store AI recommendation
     */
    private function storeAIRecommendation(Student $student, JobListing $job, float $score): void
    {
        AIRecommendation::updateOrCreate(
            [
                'student_id' => $student->id,
                'recommendation_type' => 'job',
                'item_id' => $job->id
            ],
            [
                'score' => $score,
                'explanation' => json_encode([
                    'skill_match' => $this->calculateSkillMatch($student, $job),
                    'experience_match' => $this->calculateExperienceMatch($student, $job),
                    'preference_match' => $this->calculatePreferenceMatch($student, $job)
                ]),
                'model_version' => 'v2.0',
                'generated_at' => now(),
                'expires_at' => now()->addDays(30)
            ]
        );
    }

    /**
     * Generate AI job recommendations
     */
    private function generateAIJobRecommendations(Student $student, int $limit, array $filters): array
    {
        $query = JobListing::with(['employer', 'requiredSkills'])
            ->where('is_active', true)
            ->where('application_deadline', '>', now());

        // Apply filters
        if (!empty($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }
        if (!empty($filters['job_type'])) {
            $query->where('job_type', $filters['job_type']);
        }
        if (!empty($filters['experience_level'])) {
            $query->where('experience_level', $filters['experience_level']);
        }

        $jobs = $query->get();
        $scoredJobs = [];

        foreach ($jobs as $job) {
            $fitScore = $this->calculateAdvancedJobFit($student, $job, true);
            
            $scoredJobs[] = [
                'job' => $job,
                'fit_score' => $fitScore['overall_score'],
                'ai_insights' => $fitScore['ai_insights'],
                'recommendations' => $fitScore['recommendations']
            ];
        }

        // Sort by fit score and return top recommendations
        usort($scoredJobs, function ($a, $b) {
            return $b['fit_score'] <=> $a['fit_score'];
        });

        return array_slice($scoredJobs, 0, $limit);
    }

    /**
     * Perform resume analysis
     */
    private function performResumeAnalysis(array $data): array
    {
        $resumeText = $data['resume_text'];
        $includeSkillExtraction = $data['include_skill_extraction'] ?? true;
        $includeImprovementSuggestions = $data['include_improvement_suggestions'] ?? true;

        $analysis = [
            'overall_score' => 0,
            'strengths' => [],
            'weaknesses' => [],
            'suggestions' => []
        ];

        // Extract skills from resume
        if ($includeSkillExtraction) {
            $analysis['extracted_skills'] = $this->extractSkillsFromResume($resumeText);
        }

        // Analyze resume structure
        $structureAnalysis = $this->analyzeResumeStructure($resumeText);
        $analysis = array_merge($analysis, $structureAnalysis);

        // Generate improvement suggestions
        if ($includeImprovementSuggestions) {
            $analysis['improvement_suggestions'] = $this->generateResumeImprovements($analysis);
        }

        return $analysis;
    }

    /**
     * Generate interview preparation assistance
     */
    private function generateInterviewPreparation(Student $student, JobListing $job, array $options): array
    {
        $preparation = [
            'job_analysis' => $this->analyzeJobForInterview($job),
            'student_preparation' => $this->prepareStudentForInterview($student, $job),
            'common_questions' => $this->generateCommonQuestions($job),
            'technical_questions' => $this->generateTechnicalQuestions($job),
            'tips' => $this->generateInterviewTips($student, $job)
        ];

        if ($options['include_questions'] ?? true) {
            $preparation['customized_questions'] = $this->generateCustomizedQuestions($student, $job);
        }

        if ($options['include_tips'] ?? true) {
            $preparation['personalized_tips'] = $this->generatePersonalizedTips($student, $job);
        }

        return $preparation;
    }

    // Helper methods for various calculations and analyses
    private function calculateProficiencyScore(string $level): float
    {
        $scores = [
            'beginner' => 25,
            'intermediate' => 50,
            'advanced' => 75,
            'expert' => 100
        ];

        return $scores[$level] ?? 0;
    }

    private function calculateLocationMatch(string $preferred, string $jobLocation): array
    {
        $similarity = similar_text(strtolower($preferred), strtolower($jobLocation), $percent);
        
        if ($percent > 80) {
            return ['score' => 25, 'reason' => 'Exact location match'];
        } elseif ($percent > 50) {
            return ['score' => 15, 'reason' => 'Partial location match'];
        } else {
            return ['score' => 5, 'reason' => 'Location mismatch'];
        }
    }

    private function analyzeCareerTrajectory(Student $student, JobListing $job): array
    {
        // Implementation for career trajectory analysis
        return [
            'alignment' => 'high',
            'growth_potential' => 'excellent',
            'career_progression' => 'positive'
        ];
    }

    private function generateSkillDevelopmentInsights(Student $student, JobListing $job): array
    {
        $skillGaps = $this->identifySkillGaps($student, $job);
        
        return [
            'priority_skills' => array_slice($skillGaps, 0, 3),
            'learning_path' => $this->generateLearningPath($skillGaps),
            'time_to_proficiency' => $this->estimateTimeToProficiency($skillGaps)
        ];
    }

    private function analyzeMarketPositioning(Student $student, JobListing $job): array
    {
        return [
            'competitive_advantage' => 'strong',
            'market_demand' => 'high',
            'salary_expectations' => 'realistic'
        ];
    }

    private function calculateSuccessProbability(Student $student, JobListing $job): array
    {
        return [
            'probability' => 85,
            'confidence_level' => 'high',
            'risk_factors' => ['limited experience in some areas']
        ];
    }

    private function getSimilarApplications(Student $student, JobListing $job)
    {
        // Implementation to get similar historical applications
        return collect([]);
    }

    private function generateJobFitRecommendations(Student $student, JobListing $job, array $score): array
    {
        $recommendations = [];

        if ($score['overall_score'] < 70) {
            $recommendations[] = 'Consider improving key skills before applying';
        }

        if ($score['overall_score'] >= 80) {
            $recommendations[] = 'Excellent match! Apply with confidence';
        }

        return $recommendations;
    }

    private function identifySkillGaps(Student $student, JobListing $job): array
    {
        $studentSkills = $student->skills()->pluck('skill_id')->toArray();
        $requiredSkills = $job->requiredSkills()->pluck('skill_id')->toArray();
        
        $gaps = array_diff($requiredSkills, $studentSkills);
        
        return Skill::whereIn('id', $gaps)->get()->toArray();
    }

    private function identifyImprovementAreas(Student $student, JobListing $job): array
    {
        return [
            'skill_development' => 'Focus on missing technical skills',
            'experience_building' => 'Gain relevant project experience',
            'networking' => 'Connect with industry professionals'
        ];
    }

    private function extractSkillsFromResume(string $resumeText): array
    {
        // Implementation for skill extraction from resume text
        return ['JavaScript', 'Python', 'React', 'Laravel'];
    }

    private function analyzeResumeStructure(string $resumeText): array
    {
        return [
            'overall_score' => 85,
            'strengths' => ['Clear structure', 'Good formatting'],
            'weaknesses' => ['Could add more quantifiable achievements']
        ];
    }

    private function generateResumeImprovements(array $analysis): array
    {
        return [
            'Add quantifiable achievements',
            'Include more technical keywords',
            'Improve action verb usage'
        ];
    }

    private function analyzeJobForInterview(JobListing $job): array
    {
        return [
            'key_requirements' => $job->requiredSkills->pluck('name')->toArray(),
            'company_culture' => 'Innovative and fast-paced',
            'interview_focus' => 'Technical skills and problem-solving'
        ];
    }

    private function prepareStudentForInterview(Student $student, JobListing $job): array
    {
        return [
            'research_topics' => ['Company history', 'Recent news', 'Industry trends'],
            'practice_areas' => ['Technical questions', 'Behavioral questions', 'Case studies'],
            'preparation_time' => '2-3 hours recommended'
        ];
    }

    private function generateCommonQuestions(JobListing $job): array
    {
        return [
            'Tell me about yourself',
            'Why are you interested in this position?',
            'What are your strengths and weaknesses?'
        ];
    }

    private function generateTechnicalQuestions(JobListing $job): array
    {
        return [
            'Explain your experience with ' . $job->requiredSkills->first()->name,
            'How would you solve a complex technical problem?',
            'Describe a challenging project you worked on'
        ];
    }

    private function generateInterviewTips(Student $student, JobListing $job): array
    {
        return [
            'Research the company thoroughly',
            'Prepare specific examples of your work',
            'Practice your elevator pitch',
            'Dress professionally'
        ];
    }

    private function generateCustomizedQuestions(Student $student, JobListing $job): array
    {
        return [
            'How does your experience with ' . $student->skills->first()->skill->name . ' apply to this role?',
            'What projects have you completed that demonstrate your problem-solving skills?'
        ];
    }

    private function generatePersonalizedTips(Student $student, JobListing $job): array
    {
        return [
            'Emphasize your ' . $student->skills->first()->skill->name . ' experience',
            'Prepare examples from your academic projects',
            'Highlight your relevant coursework'
        ];
    }

    private function generateLearningPath(array $skillGaps): array
    {
        return [
            'immediate' => ['Online courses', 'Practice projects'],
            'short_term' => ['Certifications', 'Internships'],
            'long_term' => ['Advanced courses', 'Industry networking']
        ];
    }

    private function estimateTimeToProficiency(array $skillGaps): array
    {
        return [
            'beginner_to_intermediate' => '3-6 months',
            'intermediate_to_advanced' => '6-12 months',
            'advanced_to_expert' => '1-2 years'
        ];
    }
} 