<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['title' => 'Leadership Fundamentals', 'description' => 'Learn the core principles of effective leadership, team management, and strategic decision-making.', 'category' => 'Leadership', 'level' => 'beginner', 'duration_minutes' => 240, 'provider' => 'Coursera', 'is_mandatory' => true],
            ['title' => 'Advanced Laravel Development', 'description' => 'Deep dive into Laravel advanced features including queues, broadcasting, and package development.', 'category' => 'Engineering', 'level' => 'advanced', 'duration_minutes' => 480, 'provider' => 'Laracasts', 'is_mandatory' => false],
            ['title' => 'Vue 3 Masterclass', 'description' => 'Comprehensive course on Vue 3 composition API, Pinia state management, and testing.', 'category' => 'Engineering', 'level' => 'intermediate', 'duration_minutes' => 360, 'provider' => 'Vue Mastery', 'is_mandatory' => false],
            ['title' => 'Effective Communication at Work', 'description' => 'Master written and verbal communication skills for the modern workplace.', 'category' => 'Professional Skills', 'level' => 'beginner', 'duration_minutes' => 120, 'provider' => 'LinkedIn Learning', 'is_mandatory' => false],
            ['title' => 'Data Privacy & Security', 'description' => 'GDPR compliance, data handling best practices, and security awareness training.', 'category' => 'Compliance', 'level' => 'beginner', 'duration_minutes' => 90, 'provider' => 'Internal', 'is_mandatory' => true],
            ['title' => 'Project Management Professional', 'description' => 'PMP certification preparation covering agile, waterfall, and hybrid methodologies.', 'category' => 'Project Management', 'level' => 'advanced', 'duration_minutes' => 600, 'provider' => 'PMI', 'is_mandatory' => false],
            ['title' => 'Docker & Kubernetes Essentials', 'description' => 'Containerization and orchestration fundamentals with hands-on labs.', 'category' => 'Engineering', 'level' => 'intermediate', 'duration_minutes' => 300, 'provider' => 'Udemy', 'is_mandatory' => false],
            ['title' => 'Emotional Intelligence at Work', 'description' => 'Develop self-awareness, empathy, and interpersonal skills for better workplace relationships.', 'category' => 'Professional Skills', 'level' => 'beginner', 'duration_minutes' => 150, 'provider' => 'Skillshare', 'is_mandatory' => false],
            ['title' => 'Financial Literacy for Non-Finance', 'description' => 'Understand financial statements, budgeting, and business financial metrics.', 'category' => 'Finance', 'level' => 'beginner', 'duration_minutes' => 180, 'provider' => 'Coursera', 'is_mandatory' => false],
            ['title' => 'Mental Health & Wellbeing', 'description' => 'Resources and strategies for maintaining mental health and work-life balance.', 'category' => 'Wellness', 'level' => 'beginner', 'duration_minutes' => 60, 'provider' => 'Internal', 'is_mandatory' => true],
        ];

        foreach ($courses as $course) {
            Course::create([
                'title' => $course['title'],
                'description' => $course['description'],
                'category' => $course['category'],
                'level' => $course['level'],
                'duration_minutes' => $course['duration_minutes'],
                'provider' => $course['provider'],
                'is_mandatory' => $course['is_mandatory'],
                'status' => 'published',
            ]);
        }

        $users = User::all();
        $courseIds = Course::pluck('id');

        foreach ($users as $user) {
            $enrolledCourses = $courseIds->random(rand(2, 5));
            foreach ($enrolledCourses as $courseId) {
                $statuses = ['enrolled', 'in_progress', 'completed'];
                $status = $statuses[array_rand($statuses)];

                CourseEnrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $courseId,
                    'progress' => $status === 'completed' ? 100 : ($status === 'in_progress' ? rand(10, 90) : 0),
                    'status' => $status,
                    'completed_at' => $status === 'completed' ? fake()->dateTimeBetween('-3 months', 'now') : null,
                    'score' => $status === 'completed' ? rand(60, 100) : null,
                ]);
            }
        }
    }
}
