<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Interview;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create sample users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@hireflix.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $reviewer = User::create([
            'name' => 'Reviewer User',
            'email' => 'reviewer@hireflix.com',
            'password' => Hash::make('password'),
            'role' => 'reviewer',
        ]);

        $candidate = User::create([
            'name' => 'John Candidate',
            'email' => 'candidate@hireflix.com',
            'password' => Hash::make('password'),
            'role' => 'candidate',
        ]);

        // Create sample interview
        $interview = Interview::create([
            'title' => 'Software Developer Interview',
            'description' => 'We are looking for a talented software developer to join our team. This interview will help us understand your technical skills and problem-solving approach.',
            'created_by' => $admin->id,
            'is_active' => true,
            'expires_at' => now()->addDays(30),
        ]);

        // Create sample questions
        $questions = [
            [
                'question_text' => 'Tell us about yourself and your experience in software development.',
                'time_limit' => 300, // 5 minutes
            ],
            [
                'question_text' => 'Describe a challenging project you worked on and how you overcame the difficulties.',
                'time_limit' => 240, // 4 minutes
            ],
            [
                'question_text' => 'What programming languages and frameworks are you most comfortable with?',
                'time_limit' => 180, // 3 minutes
            ],
            [
                'question_text' => 'How do you approach debugging and problem-solving in your code?',
                'time_limit' => 180, // 3 minutes
            ],
            [
                'question_text' => 'Why are you interested in joining our company?',
                'time_limit' => 120, // 2 minutes
            ],
        ];

        foreach ($questions as $index => $questionData) {
            Question::create([
                'interview_id' => $interview->id,
                'question_text' => $questionData['question_text'],
                'time_limit' => $questionData['time_limit'],
                'order' => $index + 1,
            ]);
        }

        // Create another sample interview
        $interview2 = Interview::create([
            'title' => 'Marketing Manager Position',
            'description' => 'We are seeking a creative and strategic marketing manager to lead our marketing initiatives.',
            'created_by' => $reviewer->id,
            'is_active' => true,
            'expires_at' => now()->addDays(15),
        ]);

        $marketingQuestions = [
            [
                'question_text' => 'Tell us about your marketing experience and key achievements.',
                'time_limit' => 300,
            ],
            [
                'question_text' => 'How would you develop a marketing strategy for a new product launch?',
                'time_limit' => 240,
            ],
            [
                'question_text' => 'Describe your experience with digital marketing tools and platforms.',
                'time_limit' => 180,
            ],
        ];

        foreach ($marketingQuestions as $index => $questionData) {
            Question::create([
                'interview_id' => $interview2->id,
                'question_text' => $questionData['question_text'],
                'time_limit' => $questionData['time_limit'],
                'order' => $index + 1,
            ]);
        }
    }
}