<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Software Engineering and Development'],
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'Human Resources and People Operations'],
            ['name' => 'Marketing', 'code' => 'MKT', 'description' => 'Marketing and Communications'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Finance and Accounting'],
            ['name' => 'Operations', 'code' => 'OPS', 'description' => 'Business Operations'],
            ['name' => 'Sales', 'code' => 'SALES', 'description' => 'Sales and Business Development'],
            ['name' => 'Product', 'code' => 'PROD', 'description' => 'Product Management'],
            ['name' => 'Design', 'code' => 'DSGN', 'description' => 'UI/UX Design'],
            ['name' => 'Customer Support', 'code' => 'SUPP', 'description' => 'Customer Support and Success'],
            ['name' => 'Legal', 'code' => 'LEGAL', 'description' => 'Legal and Compliance'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}
