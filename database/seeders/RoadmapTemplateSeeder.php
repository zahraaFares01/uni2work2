<?php // RoadmapTemplateSeeder.php
namespace Database\Seeders;

use App\Models\{RoadmapTemplate, RoadmapStep, Course, Skill};
use Illuminate\Database\Seeder;

class RoadmapTemplateSeeder extends Seeder
{
    public function run()
    {
        $templates = [
            [
                'name' => 'Full-Stack Developer Path',
                'description' => 'Comprehensive roadmap for full-stack development',
                'target_role' => 'Full-Stack Developer',
                'experience_level' => 'beginner'
            ],
            [
                'name' => 'Data Science Career Track',
                'description' => 'Path to becoming a data scientist',
                'target_role' => 'Data Scientist',
                'experience_level' => 'intermediate'
            ]
        ];

        foreach ($templates as $template) {
            $roadmap = RoadmapTemplate::create($template);

            $steps = [
                [
                    'title' => 'Learn Core Programming',
                    'description' => 'Master fundamental programming concepts',
                    'type' => 'skill',
                    'related_id' => Skill::where('name', 'PHP')->first()->id,
                    'order' => 1
                ],
                [
                    'title' => 'Complete Web Development Course',
                    'description' => 'Build responsive websites',
                    'type' => 'course',
                    'related_id' => Course::inRandomOrder()->first()->id,
                    'order' => 2
                ],
                [
                    'title' => 'Build Portfolio Project',
                    'description' => 'Create full-stack application',
                    'type' => 'project',
                    'related_id' => null,
                    'order' => 3
                ]
            ];
            
            foreach ($steps as $step) {
                $roadmap->steps()->create($step);
            }
        }
    }
}