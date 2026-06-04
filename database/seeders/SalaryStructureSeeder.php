<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalaryStructure;
use Illuminate\Database\Seeder;

class SalaryStructureSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $baseSalaries = [
            1 => 125000, 2 => 95000, 3 => 85000, 4 => 78000, 5 => 72000,
            6 => 68000, 7 => 65000, 8 => 60000, 9 => 58000, 10 => 55000,
            11 => 52000, 12 => 50000,
        ];

        foreach ($users as $user) {
            SalaryStructure::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'base_salary'    => $baseSalaries[$user->id] ?? 45000,
                    'currency'       => 'KES',
                    'payment_cycle'  => 'monthly',
                ]
            );
        }
    }
}
