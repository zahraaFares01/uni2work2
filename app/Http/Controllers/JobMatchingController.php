<?php

namespace App\Http\Controllers;

use App\Models\{Student, JobListing, Skill, AIRecommendation};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\{Auth, Validator, Cache};

class JobMatchingController extends Controller
{
    /**
     * Get job recommendations for student
     */
    public function getJobRecommendations(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $limit = $request->get('limit', 10);
            $filters = $request->only(['location', 'job_type', 'experience_level', 'salary_range']);

            $cacheKey = "job_recommendations_{$user->student->id}_" . md5(json_encode($filters));
            
            $recommendations = Cache::remember($cacheKey, 3600, function () use ($user, $limit, $filters) {
                return $this->generateJobRecommendations($user->student, $limit, $filters);
            });

            return response()->json([
                'success' => true,
                'data' => $recommendations,
                'message' => 'Job recommendations retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve job recommendations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get job match score for a specific job
     */
    public function getJobMatchScore(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'job_listing_id' => 'required|exists:job_listings,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();
            $jobListing = JobListing::with(['requiredSkills', 'employer'])->find($request->job_listing_id);

            $matchScore = $this->calculateJobMatchScore($user->student, $jobListing);

            return response()->json([
                'success' => true,
                'data' => $matchScore,
                'message' => 'Job match score calculated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to calculate job match score',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get market demand analysis
     */
    public function getMarketDemandAnalysis(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $skillIds = $request->get('skill_ids', []);

            $cacheKey = "market_demand_{$user->student->id}_" . md5(json_encode($skillIds));
            
            $analysis = Cache::remember($cacheKey, 7200, function () use ($user, $skillIds) {
                return $this->analyzeMarketDemand($user->student, $skillIds);
            });

            return response()->json([
                'success' => true,
                'data' => $analysis,
                'message' => 'Market demand analysis retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve market demand analysis',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate job recommendations
     */
    private function generateJobRecommendations(Student $student, int $limit, array $filters): array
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
            $matchScore = $this->calculateJobMatchScore($student, $job);
            
            $scoredJobs[] = [
                'job' => $job,
                'match_score' => $matchScore['overall_score'],
                'score_breakdown' => $matchScore['score_breakdown'],
                'skill_match' => $matchScore['skill_match'],
                'recommendations' => $matchScore['recommendations']
            ];
        }

        // Sort by match score and return top recommendations
        usort($scoredJobs, function ($a, $b) {
            return $b['match_score'] <=> $a['match_score'];
        });

        return array_slice($scoredJobs, 0, $limit);
    }

    /**
     * Calculate job match score
     */
    private function calculateJobMatchScore(Student $student, JobListing $job): array
    {
        // Skill match calculation
        $skillMatch = $this->calculateSkillMatch($student, $job);
        
        // Experience match calculation
        $experienceMatch = $this->calculateExperienceMatch($student, $job);
        
        // Preference match calculation
        $preferenceMatch = $this->calculatePreferenceMatch($student, $job);
        
        // Market demand bonus
        $marketDemand = $this->calculateMarketDemandBonus($student, $job);

        // Weighted final score
        $weights = [
            'skill_match' => 0.40,
            'experience_match' => 0.25,
            'preference_match' => 0.25,
            'market_demand' => 0.10
        ];

        $overallScore = ($skillMatch['match_percentage'] * $weights['skill_match']) +
                       ($experienceMatch['score'] * $weights['experience_match']) +
                       ($preferenceMatch['score'] * $weights['preference_match']) +
                       ($marketDemand['bonus_score'] * $weights['market_demand']);

        $scoreBreakdown = [
            'skill_match' => [
                'score' => $skillMatch['match_percentage'],
                'weight' => $weights['skill_match'],
                'contribution' => $skillMatch['match_percentage'] * $weights['skill_match']
            ],
            'experience_match' => [
                'score' => $experienceMatch['score'],
                'weight' => $weights['experience_match'],
                'contribution' => $experienceMatch['score'] * $weights['experience_match']
            ],
            'preference_match' => [
                'score' => $preferenceMatch['score'],
                'weight' => $weights['preference_match'],
                'contribution' => $preferenceMatch['score'] * $weights['preference_match']
            ],
            'market_demand' => [
                'score' => $marketDemand['bonus_score'],
                'weight' => $weights['market_demand'],
                'contribution' => $marketDemand['bonus_score'] * $weights['market_demand']
            ]
        ];

        // Generate recommendations
        $recommendations = $this->generateMatchRecommendations($student, $job, $overallScore);

        return [
            'overall_score' => round($overallScore, 2),
            'score_breakdown' => $scoreBreakdown,
            'skill_match' => $skillMatch,
            'experience_match' => $experienceMatch,
            'preference_match' => $preferenceMatch,
            'market_demand_bonus' => $marketDemand,
            'recommendations' => $recommendations,
            'skill_gaps' => $this->identifySkillGaps($student, $job)
        ];
    }

    /**
     * Calculate skill match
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
     * Analyze market demand
     */
    private function analyzeMarketDemand(Student $student, array $skillIds): array
    {
        $analysis = [
            'student_skills_demand' => [],
            'high_demand_skills' => [],
            'market_trends' => [],
            'salary_insights' => []
        ];

        // Analyze demand for student's skills
        $studentSkills = $student->skills()->with('skill')->get();
        foreach ($studentSkills as $studentSkill) {
            $analysis['student_skills_demand'][] = [
                'skill' => $studentSkill->skill->name,
                'demand_score' => $studentSkill->skill->market_demand_score,
                'proficiency_level' => $studentSkill->proficiency_level,
                'market_value' => $this->calculateSkillMarketValue($studentSkill->skill, $studentSkill->proficiency_level)
            ];
        }

        // Get high-demand skills
        $highDemandSkills = Skill::where('market_demand_score', '>=', 8)
            ->where('is_active', true)
            ->orderBy('market_demand_score', 'desc')
            ->limit(10)
            ->get();

        foreach ($highDemandSkills as $skill) {
            $analysis['high_demand_skills'][] = [
                'skill' => $skill->name,
                'demand_score' => $skill->market_demand_score,
                'category' => $skill->category,
                'description' => $skill->description
            ];
        }

        // Market trends (simplified)
        $analysis['market_trends'] = [
            'growing_skills' => ['AI/ML', 'Cloud Computing', 'Cybersecurity'],
            'declining_skills' => ['Legacy Systems', 'Manual Testing'],
            'emerging_skills' => ['Blockchain', 'IoT', 'Edge Computing']
        ];

        // Salary insights
        $analysis['salary_insights'] = [
            'average_salary_range' => '$60,000 - $120,000',
            'high_demand_salary_bonus' => '15-25%',
            'experience_multiplier' => '1.5x for 5+ years'
        ];

        return $analysis;
    }

    /**
     * Generate match recommendations
     */
    private function generateMatchRecommendations(Student $student, JobListing $job, float $score): array
    {
        $recommendations = [];

        if ($score < 70) {
            $recommendations[] = 'Consider improving key skills before applying';
            $recommendations[] = 'Focus on gaining relevant experience';
        }

        if ($score >= 80) {
            $recommendations[] = 'Excellent match! Apply with confidence';
            $recommendations[] = 'Highlight your relevant skills in your application';
        }

        if ($score >= 60 && $score < 80) {
            $recommendations[] = 'Good potential match - consider applying';
            $recommendations[] = 'Address skill gaps in your cover letter';
        }

        return $recommendations;
    }

    /**
     * Identify skill gaps
     */
    private function identifySkillGaps(Student $student, JobListing $job): array
    {
        $studentSkills = $student->skills()->pluck('skill_id')->toArray();
        $requiredSkills = $job->requiredSkills()->pluck('skill_id')->toArray();
        
        $gaps = array_diff($requiredSkills, $studentSkills);
        
        return Skill::whereIn('id', $gaps)->get()->toArray();
    }

    // Helper methods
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

    private function calculateSkillMarketValue(Skill $skill, string $proficiencyLevel): string
    {
        $baseValue = $skill->market_demand_score * 10000;
        $multipliers = [
            'beginner' => 0.5,
            'intermediate' => 1.0,
            'advanced' => 1.5,
            'expert' => 2.0
        ];

        $value = $baseValue * ($multipliers[$proficiencyLevel] ?? 1.0);
        return '$' . number_format($value, 0);
    }
} 