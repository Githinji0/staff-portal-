<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        Permission::firstOrCreate(['name' => 'view-users']);
        Permission::firstOrCreate(['name' => 'edit-users']);
        Permission::firstOrCreate(['name' => 'delete-users']);
        Permission::firstOrCreate(['name' => 'view-leave-requests']);
        Permission::firstOrCreate(['name' => 'approve-leave-requests']);
        Permission::firstOrCreate(['name' => 'view-pay-slips']);
        Permission::firstOrCreate(['name' => 'view-announcements']);
        Permission::firstOrCreate(['name' => 'create-announcements']);
        Permission::firstOrCreate(['name' => 'edit-announcements']);
        Permission::firstOrCreate(['name' => 'delete-announcements']);
        Permission::firstOrCreate(['name' => 'view-wiki']);
        Permission::firstOrCreate(['name' => 'create-wiki']);
        Permission::firstOrCreate(['name' => 'edit-wiki']);
        Permission::firstOrCreate(['name' => 'delete-wiki']);
        Permission::firstOrCreate(['name' => 'view-sops']);
        Permission::firstOrCreate(['name' => 'create-sops']);
        Permission::firstOrCreate(['name' => 'edit-sops']);
        Permission::firstOrCreate(['name' => 'publish-sops']);
        Permission::firstOrCreate(['name' => 'view-okrs']);
        Permission::firstOrCreate(['name' => 'create-okrs']);
        Permission::firstOrCreate(['name' => 'edit-okrs']);
        Permission::firstOrCreate(['name' => 'view-courses']);
        Permission::firstOrCreate(['name' => 'manage-courses']);
        Permission::firstOrCreate(['name' => 'view-reports']);
        Permission::firstOrCreate(['name' => 'view-audit-logs']);

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $hr = Role::firstOrCreate(['name' => 'hr']);
        $hod = Role::firstOrCreate(['name' => 'hod']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $employee = Role::firstOrCreate(['name' => 'employee']);

        $superAdmin->givePermissionTo(Permission::all());

        $admin->givePermissionTo([
            'view-users', 'edit-users', 'view-leave-requests', 'approve-leave-requests',
            'view-pay-slips', 'view-announcements', 'create-announcements', 'edit-announcements',
            'delete-announcements', 'view-wiki', 'create-wiki', 'edit-wiki', 'delete-wiki',
            'view-sops', 'create-sops', 'edit-sops', 'publish-sops',
            'view-okrs', 'view-courses', 'manage-courses',
            'view-reports', 'view-audit-logs',
        ]);

        $hr->givePermissionTo([
            'view-users', 'edit-users',
            'view-leave-requests', 'approve-leave-requests',
            'view-pay-slips',
            'view-announcements',
            'view-wiki', 'view-sops',
            'view-okrs', 'view-courses',
        ]);

        $hod->givePermissionTo([
            'view-users', 'edit-users',
            'view-leave-requests',
            'view-pay-slips',
            'view-announcements',
            'view-wiki', 'view-sops',
            'view-okrs', 'view-courses',
        ]);

        $manager->givePermissionTo([
            'view-users', 'view-leave-requests', 'approve-leave-requests',
            'view-pay-slips', 'view-announcements', 'create-announcements',
            'view-wiki', 'create-wiki', 'edit-wiki',
            'view-sops', 'view-okrs', 'create-okrs',
            'view-courses',
        ]);

        $employee->givePermissionTo([
            'view-announcements', 'view-wiki', 'view-sops',
            'view-okrs', 'create-okrs', 'edit-okrs',
            'view-courses',
        ]);
    }
}
