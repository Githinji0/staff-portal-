<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class DepartmentHeadSeeder extends Seeder
{
    public function run(): void
    {
        $headAssignments = [
            'ENG'   => 'manager@staffportal.com',
            'HR'    => 'admin@staffportal.com',
            'DSGN'  => 'sarah@staffportal.com',
            'MKT'   => 'mike@staffportal.com',
            'FIN'   => 'lisa@staffportal.com',
            'OPS'   => 'tom@staffportal.com',
            'SALES' => 'emily@staffportal.com',
            'PROD'  => 'rachel@staffportal.com',
            'SUPP'  => 'david@staffportal.com',
            'LEGAL' => 'admin@staffportal.com',
        ];

        foreach ($headAssignments as $code => $email) {
            $dept = Department::where('code', $code)->first();
            $user = User::where('email', $email)->first();
            if ($dept && $user) {
                $user->assignRole('hod');
                $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    ['department_id' => $dept->id]
                );
            }
        }
    }
}
