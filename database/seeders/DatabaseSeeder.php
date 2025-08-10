<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info(PHP_EOL);
        $this->command->info('🚀 Starting Uni2Work+ Database Seeding');
        $this->command->info('------------------------------------');
        
        $startTime = microtime(true);
        
        // Environment check
        if (App::environment('production')) {
            $this->call(ProductionSeeder::class);
            $this->command->warn('⚠ Production environment detected - only essential data seeded');
        } else {
            $this->seedFullDataset();
        }
        
       if (app()->environment('testing')) {
        $this->call(TestingSeeder::class);
    } elseif (app()->environment('local', 'development')) {
        $this->call(DevelopmentSeeder::class);
    }

        
        // Final optimizations (all environments)
        $this->call(FinalizeSeeder::class);
        
        $executionTime = round(microtime(true) - $startTime, 2);
        $this->command->info(PHP_EOL);
        $this->command->info("✅ Seeding completed in {$executionTime} seconds");
        $this->command->info(PHP_EOL);
    }
    
    protected function seedFullDataset()
    {
        $seeders = [
            // System Core
            SystemSettingSeeder::class,
            UniversitySeeder::class,
            SkillSeeder::class,
            
            // User Ecosystem
            UserSeeder::class,
            StudentSeeder::class,
            EmployerSeeder::class,
            
            // Employer Components
            EmployerPackageSeeder::class,
            EmployerSubscriptionSeeder::class,
            
            // Career Platform
            JobListingSeeder::class,
            ApplicationSeeder::class,
            
            // Education
            CourseSeeder::class,
            RoadmapTemplateSeeder::class,
            
            // Interview System
            InterviewQuestionSeeder::class,
            
            // Community
            DiscussionThreadSeeder::class,
            ThreadReplySeeder::class,
            MessageSeeder::class,
            
            // AI Features
            AIRecommendationSeeder::class,
            
            // Analytics
            UniversityReportSeeder::class,
            DataExportSeeder::class,
            
            // System Operations
            ActivityLogSeeder::class,
            NotificationSeeder::class,
            
            // Development Only
            LocalSeeder::class
        ];
        
        $progressBar = $this->command->getOutput()->createProgressBar(count($seeders));
        $progressBar->start();
        
        foreach ($seeders as $seeder) {
            $this->call($seeder);
            $progressBar->advance();
        }
        
        $progressBar->finish();
    }
}