<?php

namespace App\Services;

use Illuminate\Support\Facades\{Cache, DB, Log, Storage};
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PerformanceOptimizationService
{
    /**
     * Cache frequently accessed data
     */
    public function cacheFrequentData(): void
    {
        // Cache job listings
        $this->cacheJobListings();
        
        // Cache skill data
        $this->cacheSkillData();
        
        // Cache user statistics
        $this->cacheUserStats();
        
        // Cache system settings
        $this->cacheSystemSettings();
    }

    /**
     * Cache job listings with optimization
     */
    private function cacheJobListings(): void
    {
        $cacheKey = 'active_job_listings';
        $cacheDuration = 1800; // 30 minutes

        $jobListings = \App\Models\JobListing::with(['employer', 'requiredSkills'])
            ->where('is_active', true)
            ->where('application_deadline', '>', now())
            ->orderBy('created_at', 'desc')
            ->get();

        Cache::put($cacheKey, $jobListings, $cacheDuration);

        // Cache individual job listings for quick access
        foreach ($jobListings as $job) {
            Cache::put("job_listing_{$job->id}", $job, $cacheDuration);
        }
    }

    /**
     * Cache skill data
     */
    private function cacheSkillData(): void
    {
        $cacheKey = 'skills_data';
        $cacheDuration = 3600; // 1 hour

        $skills = \App\Models\Skill::where('is_active', true)
            ->orderBy('market_demand_score', 'desc')
            ->get();

        Cache::put($cacheKey, $skills, $cacheDuration);

        // Cache skills by category
        $skillsByCategory = $skills->groupBy('category');
        Cache::put('skills_by_category', $skillsByCategory, $cacheDuration);
    }

    /**
     * Cache user statistics
     */
    private function cacheUserStats(): void
    {
        $cacheKey = 'user_statistics';
        $cacheDuration = 900; // 15 minutes

        $stats = [
            'total_students' => \App\Models\Student::count(),
            'total_employers' => \App\Models\Employer::count(),
            'total_jobs' => \App\Models\JobListing::where('is_active', true)->count(),
            'total_applications' => \App\Models\Application::count(),
            'active_applications' => \App\Models\Application::where('status', '!=', 'withdrawn')->count()
        ];

        Cache::put($cacheKey, $stats, $cacheDuration);
    }

    /**
     * Cache system settings
     */
    private function cacheSystemSettings(): void
    {
        $cacheKey = 'system_settings';
        $cacheDuration = 7200; // 2 hours

        $settings = \App\Models\SystemSetting::pluck('value', 'key')->toArray();
        Cache::put($cacheKey, $settings, $cacheDuration);
    }

    /**
     * Optimize database queries
     */
    public function optimizeQueries(): void
    {
        // Add database indexes if they don't exist
        $this->addDatabaseIndexes();
        
        // Optimize slow queries
        $this->optimizeSlowQueries();
        
        // Clean up old data
        $this->cleanupOldData();
    }

    /**
     * Add database indexes for performance
     */
    private function addDatabaseIndexes(): void
    {
        $indexes = [
            'job_listings' => [
                'is_active_application_deadline_index' => ['is_active', 'application_deadline'],
                'location_index' => ['location'],
                'job_type_index' => ['job_type']
            ],
            'applications' => [
                'student_id_status_index' => ['student_id', 'status'],
                'job_listing_id_status_index' => ['job_listing_id', 'status'],
                'created_at_index' => ['created_at']
            ],
            'skills' => [
                'market_demand_score_index' => ['market_demand_score'],
                'category_index' => ['category']
            ],
            'notifications' => [
                'user_id_is_read_index' => ['user_id', 'is_read'],
                'created_at_index' => ['created_at']
            ]
        ];

        foreach ($indexes as $table => $tableIndexes) {
            foreach ($tableIndexes as $indexName => $columns) {
                $this->createIndexIfNotExists($table, $indexName, $columns);
            }
        }
    }

    /**
     * Create database index if it doesn't exist
     */
    private function createIndexIfNotExists(string $table, string $indexName, array $columns): void
    {
        try {
            $indexExists = DB::select("
                SELECT COUNT(*) as count 
                FROM information_schema.statistics 
                WHERE table_schema = DATABASE() 
                AND table_name = ? 
                AND index_name = ?
            ", [$table, $indexName]);

            if ($indexExists[0]->count == 0) {
                $columnList = implode(', ', $columns);
                DB::statement("CREATE INDEX {$indexName} ON {$table} ({$columnList})");
                
                Log::info("Created database index: {$indexName} on table {$table}");
            }
        } catch (\Exception $e) {
            Log::warning("Failed to create index {$indexName}: " . $e->getMessage());
        }
    }

    /**
     * Optimize slow queries
     */
    private function optimizeSlowQueries(): void
    {
        // Cache expensive queries
        $this->cacheExpensiveQueries();
        
        // Optimize common query patterns
        $this->optimizeQueryPatterns();
    }

    /**
     * Cache expensive queries
     */
    private function cacheExpensiveQueries(): void
    {
        // Cache job recommendations
        $this->cacheJobRecommendations();
        
        // Cache skill assessments
        $this->cacheSkillAssessments();
        
        // Cache user activity
        $this->cacheUserActivity();
    }

    /**
     * Cache job recommendations
     */
    private function cacheJobRecommendations(): void
    {
        $students = \App\Models\Student::with('skills')->get();
        
        foreach ($students as $student) {
            $cacheKey = "job_recommendations_{$student->id}";
            $cacheDuration = 3600; // 1 hour
            
            // Calculate recommendations (simplified for example)
            $recommendations = \App\Models\JobListing::where('is_active', true)
                ->limit(10)
                ->get();
                
            Cache::put($cacheKey, $recommendations, $cacheDuration);
        }
    }

    /**
     * Cache skill assessments
     */
    private function cacheSkillAssessments(): void
    {
        $cacheKey = 'skill_assessments';
        $cacheDuration = 7200; // 2 hours
        
        // Cache skill assessment data (placeholder for when model is created)
        $assessments = \App\Models\Skill::where('is_active', true)
            ->orderBy('market_demand_score', 'desc')
            ->limit(20)
            ->get();
            
        Cache::put($cacheKey, $assessments, $cacheDuration);
    }

    /**
     * Cache user activity
     */
    private function cacheUserActivity(): void
    {
        $users = \App\Models\User::with('studentActivityLogs')->get();
        
        foreach ($users as $user) {
            $cacheKey = "user_activity_{$user->id}";
            $cacheDuration = 1800; // 30 minutes
            
            $activity = $user->studentActivityLogs()
                ->latest()
                ->limit(50)
                ->get();
                
            Cache::put($cacheKey, $activity, $cacheDuration);
        }
    }

    /**
     * Optimize query patterns
     */
    private function optimizeQueryPatterns(): void
    {
        // Use eager loading for relationships
        $this->optimizeEagerLoading();
        
        // Use database transactions for bulk operations
        $this->optimizeBulkOperations();
    }

    /**
     * Optimize eager loading
     */
    private function optimizeEagerLoading(): void
    {
        // Example: Optimize job listings with relationships
        $jobListings = \App\Models\JobListing::with([
            'employer:id,company_name,industry',
            'requiredSkills:id,name,category',
            'applications:id,student_id,status'
        ])->get();
    }

    /**
     * Optimize bulk operations
     */
    private function optimizeBulkOperations(): void
    {
        // Use database transactions for bulk inserts/updates
        DB::transaction(function () {
            // Bulk operations here
        });
    }

    /**
     * Clean up old data
     */
    private function cleanupOldData(): void
    {
        // Clean up old notifications
        $this->cleanupOldNotifications();
        
        // Clean up old audit logs
        $this->cleanupOldAuditLogs();
        
        // Clean up old cache
        $this->cleanupOldCache();
    }

    /**
     * Clean up old notifications
     */
    private function cleanupOldNotifications(): void
    {
        $cutoffDate = now()->subMonths(6);
        
        \App\Models\Notification::where('created_at', '<', $cutoffDate)
            ->where('is_read', true)
            ->delete();
    }

    /**
     * Clean up old audit logs
     */
    private function cleanupOldAuditLogs(): void
    {
        $cutoffDate = now()->subYear();
        
        \App\Models\AuditLog::where('created_at', '<', $cutoffDate)->delete();
    }

    /**
     * Clean up old cache
     */
    private function cleanupOldCache(): void
    {
        // Clear expired cache entries
        Cache::flush();
    }

    /**
     * Optimize assets
     */
    public function optimizeAssets(): void
    {
        // Minify CSS and JS
        $this->minifyAssets();
        
        // Optimize images
        $this->optimizeImages();
        
        // Generate asset manifests
        $this->generateAssetManifests();
    }

    /**
     * Minify CSS and JS assets
     */
    private function minifyAssets(): void
    {
        $cssFiles = File::glob(public_path('css/*.css'));
        $jsFiles = File::glob(public_path('js/*.js'));
        
        foreach ($cssFiles as $file) {
            $this->minifyCSS($file);
        }
        
        foreach ($jsFiles as $file) {
            $this->minifyJS($file);
        }
    }

    /**
     * Minify CSS file
     */
    private function minifyCSS(string $filePath): void
    {
        $content = File::get($filePath);
        
        // Remove comments
        $content = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $content);
        
        // Remove whitespace
        $content = preg_replace('/\s+/', ' ', $content);
        $content = str_replace(['; ', ' {', '{ ', ' }', '} ', ': '], [';', '{', '{', '}', '}', ':'], $content);
        
        // Save minified version
        $minifiedPath = str_replace('.css', '.min.css', $filePath);
        File::put($minifiedPath, $content);
    }

    /**
     * Minify JS file
     */
    private function minifyJS(string $filePath): void
    {
        $content = File::get($filePath);
        
        // Remove comments
        $content = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $content);
        $content = preg_replace('/\/\/.*$/m', '', $content);
        
        // Remove whitespace
        $content = preg_replace('/\s+/', ' ', $content);
        
        // Save minified version
        $minifiedPath = str_replace('.js', '.min.js', $filePath);
        File::put($minifiedPath, $content);
    }

    /**
     * Optimize images
     */
    private function optimizeImages(): void
    {
        $imageFiles = File::glob(public_path('images/*.{jpg,jpeg,png,gif}'), GLOB_BRACE);
        
        foreach ($imageFiles as $file) {
            $this->optimizeImage($file);
        }
    }

    /**
     * Optimize individual image
     */
    private function optimizeImage(string $filePath): void
    {
        // This is a placeholder for image optimization
        // In a real implementation, you would use libraries like Intervention Image
        
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $filename = pathinfo($filePath, PATHINFO_FILENAME);
        
        // Create optimized version path
        $optimizedPath = dirname($filePath) . "/{$filename}-optimized.{$extension}";
        
        // For now, just copy the file
        File::copy($filePath, $optimizedPath);
    }

    /**
     * Generate asset manifests
     */
    private function generateAssetManifests(): void
    {
        $manifest = [
            'css' => $this->getAssetFiles('css'),
            'js' => $this->getAssetFiles('js'),
            'images' => $this->getAssetFiles('images'),
            'version' => config('app.version', '1.0.0'),
            'generated_at' => now()->toISOString()
        ];
        
        File::put(public_path('asset-manifest.json'), json_encode($manifest, JSON_PRETTY_PRINT));
    }

    /**
     * Get asset files
     */
    private function getAssetFiles(string $type): array
    {
        $files = File::glob(public_path("{$type}/*"), GLOB_BRACE);
        
        return array_map(function ($file) {
            return [
                'path' => str_replace(public_path(), '', $file),
                'size' => File::size($file),
                'modified' => File::lastModified($file)
            ];
        }, $files);
    }

    /**
     * Get performance metrics
     */
    public function getPerformanceMetrics(): array
    {
        return [
            'cache_hit_rate' => $this->getCacheHitRate(),
            'database_performance' => $this->getDatabasePerformance(),
            'memory_usage' => $this->getMemoryUsage(),
            'response_times' => $this->getResponseTimes(),
            'asset_sizes' => $this->getAssetSizes()
        ];
    }

    /**
     * Get cache hit rate
     */
    private function getCacheHitRate(): float
    {
        $hits = Cache::get('cache_hits', 0);
        $misses = Cache::get('cache_misses', 0);
        $total = $hits + $misses;
        
        return $total > 0 ? round(($hits / $total) * 100, 2) : 0;
    }

    /**
     * Get database performance metrics
     */
    private function getDatabasePerformance(): array
    {
        return [
            'slow_queries' => Cache::get('slow_queries', []),
            'query_count' => Cache::get('query_count', 0),
            'average_query_time' => Cache::get('average_query_time', 0)
        ];
    }

    /**
     * Get memory usage
     */
    private function getMemoryUsage(): array
    {
        return [
            'current' => memory_get_usage(true),
            'peak' => memory_get_peak_usage(true),
            'limit' => ini_get('memory_limit')
        ];
    }

    /**
     * Get response times
     */
    private function getResponseTimes(): array
    {
        return Cache::get('response_times', []);
    }

    /**
     * Get asset sizes
     */
    private function getAssetSizes(): array
    {
        $manifestPath = public_path('asset-manifest.json');
        
        if (File::exists($manifestPath)) {
            $manifest = json_decode(File::get($manifestPath), true);
            return $manifest;
        }
        
        return [];
    }
} 