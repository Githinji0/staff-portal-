<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            DepartmentSeeder::class,
            UserSeeder::class,
            LeaveRequestSeeder::class,
            PaySlipSeeder::class,
            BenefitSeeder::class,
            AnnouncementSeeder::class,
            WikiSeeder::class,
            SopSeeder::class,
            OkrSeeder::class,
            CourseSeeder::class,
            SalaryStructureSeeder::class,
            DepartmentHeadSeeder::class,
            KpiSeeder::class,
        ]);
    }
}
