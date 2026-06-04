<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Okr;
use Illuminate\Database\Seeder;

class OkrSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $okrs = [
            ['title' => 'Improve Application Performance', 'description' => 'Reduce page load times and improve overall system responsiveness', 'key_results' => '{"Reduce API response time to under 200ms": 0, "Achieve 99.9% uptime": 0, "Optimize database queries reducing N+1 issues": 0}', 'quarter' => 3, 'year' => 2026, 'type' => 'team', 'progress' => 35],
            ['title' => 'Complete Frontend Migration', 'description' => 'Migrate legacy jQuery UI to Vue 3 components', 'key_results' => '{"Migrate 10 legacy pages": 0, "Achieve 90% test coverage": 0, "Reduce bundle size by 40%": 0}', 'quarter' => 3, 'year' => 2026, 'type' => 'team', 'progress' => 50],
            ['title' => 'Personal Development - Laravel', 'description' => 'Deepen Laravel expertise through courses and hands-on projects', 'key_results' => '{"Complete Laravel certification course": 0, "Build a side project with Livewire": 0, "Write 5 technical blog posts": 0}', 'quarter' => 3, 'year' => 2026, 'type' => 'personal', 'progress' => 20],
            ['title' => 'Improve Team Collaboration', 'description' => 'Enhance cross-team communication and documentation', 'key_results' => '{"Establish weekly sync meetings": 0, "Document all major workflows": 0, "Reduce average PR review time to 24h": 0}', 'quarter' => 3, 'year' => 2026, 'type' => 'team', 'progress' => 60],
            ['title' => 'Employee Satisfaction Initiative', 'description' => 'Improve overall employee satisfaction scores', 'key_results' => '{"Conduct anonymous survey": 0, "Implement top 3 requested improvements": 0, "Achieve 85%+ satisfaction rating": 0}', 'quarter' => 3, 'year' => 2026, 'type' => 'company', 'progress' => 15],
        ];

        foreach ($okrs as $okr) {
            Okr::create([
                'user_id' => $users->random()->id,
                'title' => $okr['title'],
                'description' => $okr['description'],
                'key_results' => json_decode($okr['key_results'], true),
                'quarter' => $okr['quarter'],
                'year' => $okr['year'],
                'type' => $okr['type'],
                'status' => 'active',
                'progress' => $okr['progress'],
            ]);
        }

        foreach ($users as $user) {
            if (rand(0, 1)) {
                Okr::create([
                    'user_id' => $user->id,
                    'title' => 'Q3 Personal Goals - ' . $user->name,
                    'description' => 'Personal objectives for Q3 2026',
                    'key_results' => [
                        'Complete mandatory training' => 0,
                        'Attend at least 2 team events' => 0,
                        'Get feedback from manager' => 0,
                    ],
                    'quarter' => 3,
                    'year' => 2026,
                    'type' => 'personal',
                    'status' => 'active',
                    'progress' => rand(0, 50),
                ]);
            }
        }
    }
}
