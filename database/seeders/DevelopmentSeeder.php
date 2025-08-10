<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DevelopmentSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            SystemSettingSeeder::class,
            UniversitySeeder::class,
            SkillSeeder::class,
            UserSeeder::class,
            StudentSeeder::class,
            EmployerSeeder::class,
            EmployerPackageSeeder::class,
            EmployerSubscriptionSeeder::class,
            JobListingSeeder::class,
            ApplicationSeeder::class,
            CourseSeeder::class,
            RoadmapTemplateSeeder::class,
            AIRecommendationSeeder::class,
            InterviewQuestionSeeder::class,
            DiscussionThreadSeeder::class,
            ThreadReplySeeder::class,
            MessageSeeder::class,
            UniversityReportSeeder::class,
            ActivityLogSeeder::class,
            NotificationSeeder::class,
            LocalSeeder::class
        ]);
        
        $this->command->info('✔ Full development dataset seeded');
    }
}