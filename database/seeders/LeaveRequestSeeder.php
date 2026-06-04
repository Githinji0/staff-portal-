<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;

class LeaveRequestSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $numRequests = rand(1, 4);
            for ($i = 0; $i < $numRequests; $i++) {
                $startDate = fake()->dateTimeBetween('-6 months', '+3 months');
                $endDate = (clone $startDate)->modify('+' . rand(1, 10) . ' days');
                $status = fake()->randomElement(['pending', 'approved', 'rejected', 'cancelled']);

                LeaveRequest::create([
                    'user_id' => $user->id,
                    'type' => fake()->randomElement(['annual', 'sick', 'personal', 'maternity', 'paternity']),
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'reason' => fake()->sentence(),
                    'status' => $status,
                    'approved_by' => $status === 'approved' ? User::where('id', '!=', $user->id)->inRandomOrder()->first()->id : null,
                    'approved_at' => $status === 'approved' ? now()->subDays(rand(1, 30)) : null,
                    'notes' => $status === 'rejected' ? fake()->sentence() : null,
                ]);
            }
        }
    }
}
