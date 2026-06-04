<?php

namespace Database\Seeders;

use App\Models\Benefit;
use App\Models\User;
use App\Models\BenefitAssignment;
use Illuminate\Database\Seeder;

class BenefitSeeder extends Seeder
{
    public function run(): void
    {
        $benefits = [
            ['name' => 'Health Insurance Gold', 'description' => 'Comprehensive health insurance with dental and vision coverage', 'type' => 'health', 'provider' => 'Aetna', 'coverage_amount' => 500000],
            ['name' => 'Health Insurance Silver', 'description' => 'Basic health insurance plan', 'type' => 'health', 'provider' => 'Aetna', 'coverage_amount' => 250000],
            ['name' => 'Dental Plan', 'description' => 'Dental care coverage', 'type' => 'dental', 'provider' => 'Delta Dental', 'coverage_amount' => 10000],
            ['name' => 'Vision Plan', 'description' => 'Eye care and glasses coverage', 'type' => 'vision', 'provider' => 'VSP', 'coverage_amount' => 5000],
            ['name' => 'Life Insurance', 'description' => 'Term life insurance', 'type' => 'insurance', 'provider' => 'MetLife', 'coverage_amount' => 200000],
            ['name' => '401k Retirement Plan', 'description' => 'Retirement savings with company match', 'type' => 'other', 'provider' => 'Fidelity', 'coverage_amount' => null],
            ['name' => 'Wellness Program', 'description' => 'Gym membership and wellness benefits', 'type' => 'other', 'provider' => 'ClassPass', 'coverage_amount' => 1200],
        ];

        foreach ($benefits as $benefit) {
            Benefit::create($benefit);
        }

        $users = User::all();
        $benefitIds = Benefit::pluck('id');

        foreach ($users as $user) {
            $assignedBenefits = $benefitIds->random(rand(2, 4));
            foreach ($assignedBenefits as $benefitId) {
                BenefitAssignment::create([
                    'user_id' => $user->id,
                    'benefit_id' => $benefitId,
                    'enrolled_at' => fake()->dateTimeBetween('-2 years', 'now'),
                    'status' => fake()->randomElement(['active', 'active', 'active', 'suspended']),
                ]);
            }
        }
    }
}
