<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'university_id',
        'phone',
        'location',
        'graduation_year',
        'degree_type',
        'major',
        'gpa',
        'bio',
        'profile_picture',
        'resume_url',
        'linkedin_url',
        'social_links'
    ];

    protected $casts = [
        'social_links' => 'array',
        'gpa' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'student_skills')
                    ->withPivot('proficiency_level', 'verified', 'verified_at')
                    ->withTimestamps();
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function roadmap()
    {
        return $this->hasOne(Roadmap::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'student_courses')
                    ->withPivot('status', 'progress_percentage', 'started_at', 'completed_at')
                    ->withTimestamps();
    }

    public function activityLogs()
    {
        return $this->hasMany(StudentActivityLog::class, 'user_id', 'user_id');
    }

    public function achievements()
    {
        return $this->hasMany(StudentAchievement::class);
    }

    public function interviews()
    {
        return $this->hasMany(StudentInterview::class);
    }

    public function portfolio()
    {
        return $this->hasOne(StudentPortfolio::class);
    }

    public function talentPools()
    {
        return $this->belongsToMany(TalentPool::class, 'talent_pool_student');
    }

    // Query Caching Methods
    public static function getCachedProfile($id, $minutes = 60)
    {
        return Cache::remember("student_{$id}_profile", $minutes * 60, function () use ($id) {
            return self::with(['user', 'university', 'skills', 'roadmap'])->findOrFail($id);
        });
    }

    public static function getCachedWithSkills($id, $minutes = 30)
    {
        return Cache::remember("student_{$id}_skills", $minutes * 60, function () use ($id) {
            return self::with(['skills' => function ($query) {
                $query->where('verified', true);
            }])->findOrFail($id);
        });
    }

    public static function getCachedApplications($id, $minutes = 15)
    {
        return Cache::remember("student_{$id}_applications", $minutes * 60, function () use ($id) {
            return self::with(['applications' => function ($query) {
                $query->orderBy('applied_at', 'desc');
            }])->findOrFail($id);
        });
    }

    public static function getCachedByUniversity($universityId, $minutes = 30)
    {
        return Cache::remember("university_{$universityId}_students", $minutes * 60, function () use ($universityId) {
            return self::with(['user', 'skills'])
                    ->where('university_id', $universityId)
                    ->where('graduation_year', '>=', now()->year)
                    ->get();
        });
    }

    public static function getCachedByLocation($location, $minutes = 60)
    {
        return Cache::remember("students_location_{$location}", $minutes * 60, function () use ($location) {
            return self::with(['user', 'university'])
                    ->where('location', 'like', "%{$location}%")
                    ->where('graduation_year', '>=', now()->year)
                    ->get();
        });
    }

    public static function getCachedStats($minutes = 60)
    {
        return Cache::remember('students_stats', $minutes * 60, function () {
            return [
                'total' => self::count(),
                'by_graduation_year' => self::selectRaw('graduation_year, COUNT(*) as count')
                    ->groupBy('graduation_year')
                    ->orderBy('graduation_year')
                    ->get(),
                'by_degree_type' => self::selectRaw('degree_type, COUNT(*) as count')
                    ->groupBy('degree_type')
                    ->get(),
                'by_university' => self::with('university:id,name')
                    ->selectRaw('university_id, COUNT(*) as count')
                    ->groupBy('university_id')
                    ->get()
            ];
        });
    }

    // Cache Invalidation Methods
    public function invalidateCache()
    {
        Cache::forget("student_{$this->id}_profile");
        Cache::forget("student_{$this->id}_skills");
        Cache::forget("student_{$this->id}_applications");
        Cache::forget("university_{$this->university_id}_students");
        Cache::forget("students_location_{$this->location}");
        Cache::forget('students_stats');
    }

    protected static function boot()
    {
        parent::boot();

        // Invalidate cache when student is updated
        static::updated(function ($student) {
            $student->invalidateCache();
        });

        // Invalidate cache when student is deleted
        static::deleted(function ($student) {
            $student->invalidateCache();
        });
    }
}