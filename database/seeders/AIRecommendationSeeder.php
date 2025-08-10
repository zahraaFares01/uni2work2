<?php

namespace Database\Seeders;

use App\Models\{AIRecommendation, Student, JobListing, Skill};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AIRecommendationSeeder extends Seeder
{
    public function run()
    {
        $students = Student::with('skills')->get();
        $jobs = JobListing::active()->with('skills')->get();

        foreach ($students as $student) {
            $recommendations = [];
            
            foreach ($jobs as $job) {
                $matchScore = $this->calculateMatchScore($student, $job);
                
                if ($matchScore >= 65) {
                    $recommendations[] = [
                        'student_id' => $student->id,
                        'job_listing_id' => $job->id,
                        'fit_score' => $matchScore,
                        'match_reasons' => json_encode($this->getMatchReasons($student, $job)),
                        'recommended_at' => now()
                    ];
                    
                    // Limit to 5 recommendations per student
                    if (count($recommendations) >= 5) break;
                }
            }
            
            // Batch insert for performance
            if (!empty($recommendations)) {
                DB::table('ai_recommendations')->insert($recommendations);
            }
        }
    }

    private function calculateMatchScore(Student $student, JobListing $job): float
    {
        $baseScore = 0;
        
        // 1. Skill matching (50% weight)
        $studentSkills = $student->skills->pluck('id')->toArray();
        $jobSkills = $job->skills->pluck('id')->toArray();
        $skillMatchCount = count(array_intersect($studentSkills, $jobSkills));
        $skillMatchPercent = $skillMatchCount / max(1, count($jobSkills));
        $baseScore += $skillMatchPercent * 50;
        
        // 2. Major relevance (20% weight)
        $majorKeywords = [
            'computer' => ['software', 'developer', 'engineer'],
            'business' => ['marketing', 'finance', 'analyst'],
            'design' => ['designer', 'ui', 'ux']
        ];
        
        foreach ($majorKeywords as $major => $keywords) {
            if (stripos($student->major, $major) !== false) {
                foreach ($keywords as $keyword) {
                    if (stripos($job->title, $keyword) !== false) {
                        $baseScore += 20;
                        break 2;
                    }
                }
            }
        }
        
        // 3. GPA consideration (10% weight)
        if ($student->gpa >= 3.5 && $job->is_premium) {
            $baseScore += 10;
        }
        
        // 4. University ranking (10% weight)
        $universityRank = $student->university->ranking;
        if ($universityRank <= 100) {
            $baseScore += 10;
        } elseif ($universityRank <= 300) {
            $baseScore += 5;
        }
        
        // 5. Experience bonus (10% weight)
        if ($student->has_experience && $job->requires_experience) {
            $baseScore += 10;
        }
        
        // Add some randomness to avoid identical scores
        return min(100, $baseScore + rand(-5, 5));
    }

    private function getMatchReasons(Student $student, JobListing $job): array
    {
        $reasons = [];
        
        // Skill match
        $commonSkills = $student->skills->pluck('name')
            ->intersect($job->skills->pluck('name'));
            
        if ($commonSkills->count() > 2) {
            $reasons[] = 'skills_match';
        }
        
        // Major relevance
        if (stripos($job->title, substr($student->major, 0, 5)) !== false) {
            $reasons[] = 'major_relevance';
        }
        
        // University prestige
        if ($student->university->ranking <= 100) {
            $reasons[] = 'university_prestige';
        }
        
        return $reasons;
    }
}