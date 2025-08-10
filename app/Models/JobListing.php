<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class JobListing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employer_id',
        'title',
        'description',
        'location',
        'job_type',
        'salary_range',
        'application_deadline',
        'is_remote',
        'experience_level',
        'is_active',
        'view_count',
        'requirements'
    ];

    protected $casts = [
        'requirements' => 'array',
        'application_deadline' => 'date',
        'is_remote' => 'boolean',
        'is_active' => 'boolean',
        'view_count' => 'integer'
    ];

    public function employer()
    {
        return $this->belongsTo(Employer::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function requiredSkills()
    {
        return $this->belongsToMany(Skill::class, 'job_required_skills')
                    ->withPivot('importance', 'minimum_experience')
                    ->withTimestamps();
    }

    // Query Caching Methods
    public static function getCachedActive($minutes = 15)
    {
        return Cache::remember('active_job_listings', $minutes * 60, function () {
            return self::with(['employer', 'requiredSkills'])
                    ->where('is_active', true)
                    ->where('application_deadline', '>=', now())
                    ->orderBy('created_at', 'desc')
                    ->get();
        });
    }

    public static function getCachedByLocation($location, $minutes = 30)
    {
        return Cache::remember("jobs_location_{$location}", $minutes * 60, function () use ($location) {
            return self::with(['employer', 'requiredSkills'])
                    ->where('location', 'like', "%{$location}%")
                    ->where('is_active', true)
                    ->where('application_deadline', '>=', now())
                    ->orderBy('created_at', 'desc')
                    ->get();
        });
    }

    public static function getCachedByEmployer($employerId, $minutes = 30)
    {
        return Cache::remember("employer_{$employerId}_jobs", $minutes * 60, function () use ($employerId) {
            return self::with(['requiredSkills', 'applications'])
                    ->where('employer_id', $employerId)
                    ->orderBy('created_at', 'desc')
                    ->get();
        });
    }

    public static function getCachedByExperienceLevel($level, $minutes = 60)
    {
        return Cache::remember("jobs_experience_{$level}", $minutes * 60, function () use ($level) {
            return self::with(['employer', 'requiredSkills'])
                    ->where('experience_level', $level)
                    ->where('is_active', true)
                    ->where('application_deadline', '>=', now())
                    ->orderBy('created_at', 'desc')
                    ->get();
        });
    }

    public static function getCachedPopular($limit = 10, $minutes = 15)
    {
        return Cache::remember("popular_jobs_{$limit}", $minutes * 60, function () use ($limit) {
            return self::with(['employer', 'requiredSkills'])
                    ->where('is_active', true)
                    ->where('application_deadline', '>=', now())
                    ->orderBy('view_count', 'desc')
                    ->limit($limit)
                    ->get();
        });
    }

    public static function getCachedStats($minutes = 60)
    {
        return Cache::remember('job_listings_stats', $minutes * 60, function () {
            return [
                'total' => self::count(),
                'active' => self::where('is_active', true)->count(),
                'by_type' => self::selectRaw('job_type, COUNT(*) as count')
                    ->groupBy('job_type')
                    ->get(),
                'by_experience' => self::selectRaw('experience_level, COUNT(*) as count')
                    ->groupBy('experience_level')
                    ->get(),
                'by_location' => self::selectRaw('location, COUNT(*) as count')
                    ->groupBy('location')
                    ->orderBy('count', 'desc')
                    ->limit(10)
                    ->get(),
                'remote_count' => self::where('is_remote', true)->count()
            ];
        });
    }

    public static function getCachedWithSkills($id, $minutes = 30)
    {
        return Cache::remember("job_{$id}_with_skills", $minutes * 60, function () use ($id) {
            return self::with(['employer', 'requiredSkills', 'applications'])
                    ->findOrFail($id);
        });
    }

    // Cache Invalidation Methods
    public function invalidateCache()
    {
        Cache::forget('active_job_listings');
        Cache::forget("employer_{$this->employer_id}_jobs");
        Cache::forget("jobs_location_{$this->location}");
        Cache::forget("jobs_experience_{$this->experience_level}");
        Cache::forget("job_{$this->id}_with_skills");
        Cache::forget('job_listings_stats');
        Cache::forget('popular_jobs_10');
    }

    protected static function boot()
    {
        parent::boot();

        // Invalidate cache when job listing is updated
        static::updated(function ($jobListing) {
            $jobListing->invalidateCache();
        });

        // Invalidate cache when job listing is deleted
        static::deleted(function ($jobListing) {
            $jobListing->invalidateCache();
        });
    }
}