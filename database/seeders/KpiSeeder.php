<?php

namespace Database\Seeders;

use App\Models\Kpi;
use App\Models\KpiEntry;
use App\Models\User;
use Illuminate\Database\Seeder;

class KpiSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            ['name' => 'Task Completion Rate', 'slug' => 'task-completion-rate', 'description' => 'Percentage of assigned tasks completed on time', 'unit' => '%', 'target_value' => 90, 'weight' => 2.0, 'period_type' => 'monthly'],
            ['name' => 'Code Quality Score', 'slug' => 'code-quality-score', 'description' => 'Average code review score across all PRs', 'unit' => 'rating', 'target_value' => 4.0, 'weight' => 1.5, 'period_type' => 'monthly'],
            ['name' => 'Client Satisfaction', 'slug' => 'client-satisfaction', 'description' => 'Average client feedback score', 'unit' => 'rating', 'target_value' => 4.5, 'weight' => 2.5, 'period_type' => 'quarterly'],
            ['name' => 'On-time Delivery', 'slug' => 'on-time-delivery', 'description' => 'Percentage of deliverables submitted on or before deadline', 'unit' => '%', 'target_value' => 95, 'weight' => 2.0, 'period_type' => 'monthly'],
            ['name' => 'Learning Hours', 'slug' => 'learning-hours', 'description' => 'Hours spent on professional development per month', 'unit' => 'hours', 'target_value' => 10, 'weight' => 1.0, 'period_type' => 'monthly'],
            ['name' => 'Team Collaboration', 'slug' => 'team-collaboration', 'description' => 'Peer feedback rating on collaboration and teamwork', 'unit' => 'rating', 'target_value' => 4.0, 'weight' => 1.0, 'period_type' => 'monthly'],
        ];

        foreach ($definitions as $def) {
            Kpi::firstOrCreate(['slug' => $def['slug']], $def);
        }

        $users = User::all();
        $kpis = Kpi::all();
        $admin = User::role('super-admin')->first() ?? User::first();

        $periods = collect();
        $start = now()->subMonths(11)->startOfMonth();
        for ($i = 0; $i < 12; $i++) {
            $periods->push($start->copy()->addMonths($i)->format('Y-m'));
        }

        foreach ($users as $user) {
            foreach ($kpis as $kpi) {
                $baseTarget = (float) $kpi->target_value;
                foreach ($periods as $period) {
                    $fluctuation = fake()->randomFloat(1, -15, 15);
                    $actual = max(0.1, $baseTarget + $fluctuation);
                    $score = round(($actual / $baseTarget) * 100, 2);
                    $rating = match (true) {
                        $score >= 120 => 'far_exceeds',
                        $score >= 100 => 'exceeds',
                        $score >= 80  => 'meets',
                        $score >= 60  => 'below',
                        default       => 'far_below',
                    };

                    KpiEntry::firstOrCreate(
                        ['kpi_id' => $kpi->id, 'user_id' => $user->id, 'period' => $period],
                        [
                            'target_value' => $baseTarget,
                            'weight' => $kpi->weight,
                            'assigned_by' => $admin->id,
                            'actual_value' => $actual,
                            'score_percentage' => $score,
                            'rating' => $rating,
                        ]
                    );
                }
            }
        }
    }
}
