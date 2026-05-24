<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Admin permissions
            'manage-doctors', 'view-doctors', 'create-doctors', 'edit-doctors', 'delete-doctors',
            'manage-patients', 'view-patients', 'create-patients', 'edit-patients', 'delete-patients',
            'manage-appointments', 'view-appointments', 'create-appointments', 'edit-appointments', 'delete-appointments',
            'manage-medical-records', 'view-medical-records', 'create-medical-records', 'edit-medical-records',
            'manage-billing', 'view-billing', 'create-invoices', 'record-payments',
            'view-dashboard', 'view-reports', 'manage-settings',
            // Doctor permissions
            'view-own-appointments', 'update-appointment-status',
            'view-own-patients', 'add-diagnosis', 'add-prescription',
            'manage-own-schedule', 'view-own-profile', 'edit-own-profile',
            // Patient permissions
            'book-appointment', 'cancel-own-appointment',
            'view-own-prescriptions', 'view-own-medical-records',
            'view-own-invoices', 'upload-medical-files', 'edit-own-profile',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());

        $doctor = Role::firstOrCreate(['name' => 'Doctor', 'guard_name' => 'web']);
        $doctor->syncPermissions([
            'view-own-appointments', 'update-appointment-status',
            'view-own-patients', 'add-diagnosis', 'add-prescription',
            'manage-own-schedule', 'view-own-profile', 'edit-own-profile',
            'view-medical-records', 'create-medical-records', 'edit-medical-records',
            'view-dashboard',
        ]);

        $patient = Role::firstOrCreate(['name' => 'Patient', 'guard_name' => 'web']);
        $patient->syncPermissions([
            'book-appointment', 'cancel-own-appointment',
            'view-own-prescriptions', 'view-own-medical-records',
            'view-own-invoices', 'upload-medical-files', 'edit-own-profile',
            'view-dashboard',
        ]);
    }
}
