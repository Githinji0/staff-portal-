<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Department;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::pluck('id', 'code');

        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@staffportal.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $adminUser->assignRole('admin');
        $adminUser->assignRole('hr');
        Profile::create([
            'user_id' => $adminUser->id,
            'employee_id' => 'EMP-001',
            'phone' => '+1-555-0101',
            'hire_date' => '2022-01-15',
            'department_id' => $departments['HR'],
            'position' => 'HR Administrator',
        ]);

        $managerUser->assignRole('manager');
        $managerUser->assignRole('hod');
        Profile::create([
            'user_id' => $managerUser->id,
            'employee_id' => 'EMP-002',
            'phone' => '+1-555-0102',
            'hire_date' => '2021-06-01',
            'department_id' => $departments['ENG'],
            'position' => 'Engineering Manager',
        ]);

        $employees = [
            ['name' => 'John Developer', 'email' => 'john@staffportal.com', 'emp_id' => 'EMP-003', 'dept' => 'ENG', 'pos' => 'Senior Developer', 'phone' => '+1-555-0103'],
            ['name' => 'Sarah Designer', 'email' => 'sarah@staffportal.com', 'emp_id' => 'EMP-004', 'dept' => 'DSGN', 'pos' => 'UI/UX Designer', 'phone' => '+1-555-0104'],
            ['name' => 'Mike Miller', 'email' => 'mike@staffportal.com', 'emp_id' => 'EMP-005', 'dept' => 'MKT', 'pos' => 'Marketing Lead', 'phone' => '+1-555-0105'],
            ['name' => 'Lisa Brown', 'email' => 'lisa@staffportal.com', 'emp_id' => 'EMP-006', 'dept' => 'FIN', 'pos' => 'Financial Analyst', 'phone' => '+1-555-0106'],
            ['name' => 'Tom Wilson', 'email' => 'tom@staffportal.com', 'emp_id' => 'EMP-007', 'dept' => 'OPS', 'pos' => 'Operations Manager', 'phone' => '+1-555-0107'],
            ['name' => 'Emily Davis', 'email' => 'emily@staffportal.com', 'emp_id' => 'EMP-008', 'dept' => 'SALES', 'pos' => 'Sales Representative', 'phone' => '+1-555-0108'],
            ['name' => 'Alex Chen', 'email' => 'alex@staffportal.com', 'emp_id' => 'EMP-009', 'dept' => 'ENG', 'pos' => 'Backend Developer', 'phone' => '+1-555-0109'],
            ['name' => 'Rachel Green', 'email' => 'rachel@staffportal.com', 'emp_id' => 'EMP-010', 'dept' => 'PROD', 'pos' => 'Product Manager', 'phone' => '+1-555-0110'],
            ['name' => 'David Kim', 'email' => 'david@staffportal.com', 'emp_id' => 'EMP-011', 'dept' => 'SUPP', 'pos' => 'Support Lead', 'phone' => '+1-555-0111'],
        ];

        $managerProfile = Profile::where('user_id', $managerUser->id)->first();

        foreach ($employees as $emp) {
            $user = User::create([
                'name' => $emp['name'],
                'email' => $emp['email'],
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
            $user->assignRole('employee');

            Profile::create([
                'user_id' => $user->id,
                'employee_id' => $emp['emp_id'],
                'phone' => $emp['phone'],
                'hire_date' => fake()->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
                'department_id' => $departments[$emp['dept']],
                'manager_id' => $managerUser->id,
                'position' => $emp['pos'],
            ]);
        }

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@staffportal.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super-admin');
        Profile::create([
            'user_id' => $superAdmin->id,
            'employee_id' => 'EMP-000',
            'phone' => '+1-555-0000',
            'hire_date' => '2020-01-01',
            'department_id' => $departments['HR'],
            'position' => 'System Administrator',
        ]);
    }
}
