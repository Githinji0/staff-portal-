<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaySlip;
use Illuminate\Database\Seeder;

class PaySlipSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $baseSalaries = [
            'EMP-000' => 120000,
            'EMP-001' => 75000,
            'EMP-002' => 110000,
            'EMP-003' => 95000,
            'EMP-004' => 85000,
            'EMP-005' => 80000,
            'EMP-006' => 78000,
            'EMP-007' => 82000,
            'EMP-008' => 65000,
            'EMP-009' => 88000,
            'EMP-010' => 92000,
            'EMP-011' => 60000,
        ];

        foreach ($users as $user) {
            $profile = $user->profile;
            $salary = $baseSalaries[$profile->employee_id] ?? 70000;
            $monthlyGross = round($salary / 12, 2);

            for ($m = 1; $m <= 6; $m++) {
                $periodStart = now()->subMonths(6 - $m)->startOfMonth();
                $periodEnd = (clone $periodStart)->endOfMonth();
                $deductions = round($monthlyGross * (rand(20, 30) / 100), 2);
                $netAmount = $monthlyGross - $deductions;

                PaySlip::create([
                    'user_id' => $user->id,
                    'period_start' => $periodStart->format('Y-m-d'),
                    'period_end' => $periodEnd->format('Y-m-d'),
                    'gross_amount' => $monthlyGross,
                    'deductions' => $deductions,
                    'net_amount' => $netAmount,
                    'currency' => 'KES',
                    'status' => fake()->randomElement(['issued', 'paid']),
                ]);
            }
        }
    }
}
