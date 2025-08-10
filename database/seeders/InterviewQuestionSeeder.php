<?php

namespace Database\Seeders;

use App\Models\InterviewQuestion;
use Illuminate\Database\Seeder;

class InterviewQuestionSeeder extends Seeder
{
    private $categories = ['technical', 'behavioral', 'system-design', 'case-study'];

    public function run()
    {
        $questions = [
            [
                'question' => 'Explain the MVC architecture in Laravel',
                'category' => 'technical',
                'difficulty' => 'medium',
                'sample_answer' => 'MVC stands for Model-View-Controller...',
                'tips' => 'Focus on the separation of concerns',
                'popularity' => 85
            ],
            [
                'question' => 'Describe a time you resolved a team conflict',
                'category' => 'behavioral',
                'difficulty' => 'easy',
                'sample_answer' => 'Use the STAR method (Situation, Task, Action, Result)',
                'popularity' => 75
            ]
        ];

        foreach ($questions as $question) {
            InterviewQuestion::create($question);
        }

        // Generate random questions
        InterviewQuestion::factory()
            ->count(50)
            ->create(['category' => $this->categories[array_rand($this->categories)]]);
    }
}