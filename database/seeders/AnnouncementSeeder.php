<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $announcements = [
            ['title' => 'Welcome to the New Staff Portal', 'content' => "We are excited to announce the launch of our new Staff Portal! This platform will serve as your central hub for all HR services, company communications, knowledge base, and learning resources.\n\nPlease take some time to explore the features and update your profile.", 'type' => 'news', 'priority' => 'high', 'is_pinned' => true],
            ['title' => 'Office Holiday Schedule - Q3', 'content' => 'Please find below the upcoming holidays for Q3:\n\n- Independence Day: July 4th\n- Labor Day: First Monday of September\n\nPlan your leave accordingly.', 'type' => 'announcement', 'priority' => 'normal', 'is_pinned' => false],
            ['title' => 'Quarterly Town Hall Meeting', 'content' => 'Join us for the quarterly town hall meeting on Friday at 2 PM EST. We will discuss Q2 results, upcoming initiatives, and answer your questions.\n\nMeeting link will be shared via email.', 'type' => 'announcement', 'priority' => 'high', 'is_pinned' => false],
            ['title' => 'New Learning & Development Platform', 'content' => 'We have partnered with leading course providers to bring you a comprehensive learning platform. Browse courses in leadership, technical skills, and personal development.\n\nEach employee gets a learning budget of $2,000 per year.', 'type' => 'news', 'priority' => 'normal', 'is_pinned' => false],
            ['title' => 'Security Alert: Phishing Awareness', 'content' => 'There has been an increase in phishing attempts targeting our organization. Never click on suspicious links or share your credentials.\n\nReport any suspicious emails to IT immediately.', 'type' => 'alert', 'priority' => 'urgent', 'is_pinned' => true],
            ['title' => 'Team Building Event - August', 'content' => 'Save the date! Our annual team building event will be held on August 15th at Riverside Park. Activities include kayaking, BBQ, and team challenges.\n\nRegister through the HR portal by July 30th.', 'type' => 'announcement', 'priority' => 'low', 'is_pinned' => false],
            ['title' => 'Updated Remote Work Policy', 'content' => 'Please review the updated remote work policy effective next month. Key changes include:\n\n- Hybrid schedule: 3 days in office, 2 days remote\n- Equipment stipend increased to $500\n- New collaboration tools will be provided', 'type' => 'announcement', 'priority' => 'high', 'is_pinned' => false],
        ];

        foreach ($announcements as $ann) {
            Announcement::create([
                'user_id' => $users->random()->id,
                'title' => $ann['title'],
                'content' => $ann['content'],
                'type' => $ann['type'],
                'priority' => $ann['priority'],
                'published_at' => fake()->dateTimeBetween('-3 months', 'now'),
                'expires_at' => rand(0, 1) ? now()->addMonths(rand(1, 6)) : null,
                'is_pinned' => $ann['is_pinned'],
            ]);
        }
    }
}
