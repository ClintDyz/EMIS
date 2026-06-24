<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view-dashboard',
            'view-offices', 'create-offices', 'edit-offices', 'delete-offices',
            'view-suppliers', 'create-suppliers', 'edit-suppliers', 'delete-suppliers',
            'view-equipment-categories', 'create-equipment-categories', 'edit-equipment-categories', 'delete-equipment-categories',
            'view-equipments', 'create-equipments', 'edit-equipments', 'delete-equipments',
            'view-assignments', 'create-assignments', 'edit-assignments', 'delete-assignments',
            'view-maintenance-schedules', 'create-maintenance-schedules', 'edit-maintenance-schedules', 'delete-maintenance-schedules',
            'view-maintenance-records', 'create-maintenance-records', 'edit-maintenance-records', 'delete-maintenance-records',
            'view-calibrations', 'create-calibrations', 'edit-calibrations', 'delete-calibrations',
            'view-inspections', 'create-inspections', 'edit-inspections', 'delete-inspections',
            'view-repairs', 'create-repairs', 'edit-repairs', 'delete-repairs',
            'view-transfers', 'create-transfers', 'edit-transfers', 'delete-transfers',
            'view-disposals', 'create-disposals', 'edit-disposals', 'delete-disposals',
            'view-utilizations', 'create-utilizations', 'edit-utilizations', 'delete-utilizations',
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents',
            'view-notifications',
            'view-audit-logs',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());

        $custodian = Role::firstOrCreate(['name' => 'Property Custodian', 'guard_name' => 'web']);
        $custodian->syncPermissions([
            'view-dashboard', 'view-equipments', 'create-equipments', 'edit-equipments',
            'view-assignments', 'create-assignments', 'edit-assignments',
            'view-transfers', 'create-transfers', 'edit-transfers',
            'view-disposals', 'create-disposals', 'edit-disposals',
            'view-utilizations', 'view-documents', 'view-notifications',
        ]);

        $inspector = Role::firstOrCreate(['name' => 'Inspector', 'guard_name' => 'web']);
        $inspector->syncPermissions([
            'view-dashboard', 'view-equipments',
            'view-inspections', 'create-inspections', 'edit-inspections',
            'view-calibrations', 'create-calibrations', 'edit-calibrations',
            'view-notifications',
        ]);

        $technician = Role::firstOrCreate(['name' => 'Technician', 'guard_name' => 'web']);
        $technician->syncPermissions([
            'view-dashboard', 'view-equipments',
            'view-maintenance-schedules', 'create-maintenance-schedules', 'edit-maintenance-schedules',
            'view-maintenance-records', 'create-maintenance-records', 'edit-maintenance-records',
            'view-repairs', 'create-repairs', 'edit-repairs',
            'view-notifications',
        ]);

        $employee = Role::firstOrCreate(['name' => 'Employee', 'guard_name' => 'web']);
        $employee->syncPermissions([
            'view-dashboard', 'view-equipments',
            'view-assignments', 'view-utilizations', 'view-notifications',
        ]);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@emis.local'],
            [
                'employee_id' => 'ADM-001',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'contact_no' => '09170000000',
                'position' => 'System Administrator',
                'role' => 'admin',
                'status' => 'active',
                'password' => bcrypt('password'),
            ]
        );
        $adminUser->assignRole('Admin');
    }
}
