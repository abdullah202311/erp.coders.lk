<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Setting;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'clients.view', 'clients.create', 'clients.update', 'clients.delete',
            'projects.view', 'projects.create', 'projects.update', 'projects.delete',
            'tasks.view', 'tasks.create', 'tasks.update', 'tasks.delete',
            'payments.view', 'payments.create', 'payments.update', 'payments.delete',
            'invoices.view', 'invoices.create', 'invoices.update', 'invoices.delete',
            'quotations.view', 'quotations.create', 'quotations.update', 'quotations.delete',
            'expenses.view', 'expenses.create', 'expenses.update', 'expenses.delete',
            'employees.view', 'employees.create', 'employees.update', 'employees.delete',
            'attendance.view', 'attendance.create', 'attendance.update',
            'reminders.view', 'reminders.create', 'reminders.update',
            'reports.view',
            'client_portal.view',
            'employee_portal.view',
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $roles = [
            'Super Admin' => $permissions,
            'Admin' => array_filter($permissions, fn (string $permission) => $permission !== 'settings.manage'),
            'Manager' => [
                'dashboard.view', 'clients.view', 'clients.create', 'clients.update',
                'projects.view', 'projects.create', 'projects.update',
                'tasks.view', 'tasks.create', 'tasks.update',
                'payments.view', 'invoices.view', 'quotations.view',
                'employees.view', 'attendance.view', 'reminders.view', 'reports.view',
            ],
            'Accountant' => [
                'dashboard.view', 'clients.view', 'payments.view', 'payments.create', 'payments.update',
                'invoices.view', 'invoices.create', 'invoices.update',
                'quotations.view', 'expenses.view', 'expenses.create', 'expenses.update', 'reports.view',
            ],
            'Developer / Employee' => ['projects.view', 'tasks.view', 'attendance.view', 'employee_portal.view'],
            'Client' => ['client_portal.view'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }

        $employee = Employee::firstOrCreate(
            ['email' => 'admin@coders.lk'],
            [
                'employee_code' => 'EMP-0001',
                'name' => 'System Administrator',
                'phone' => '0770000000',
                'role_title' => 'Super Admin',
                'salary' => 0,
                'joining_date' => now()->toDateString(),
                'status' => 'active',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@coders.lk'],
            [
                'name' => 'System Administrator',
                'phone' => '0770000000',
                'password' => Hash::make('ChangeMe123!'),
                'status' => 'active',
                'user_type' => 'employee',
                'employee_id' => $employee->id,
            ]
        );

        $admin->syncRoles(['Super Admin']);

        foreach (['Laravel', 'Vue.js', 'React', 'Bootstrap', 'MySQL', 'PHP'] as $technology) {
            Technology::firstOrCreate([
                'slug' => str($technology)->slug()->toString(),
            ], [
                'name' => $technology,
            ]);
        }

        $settings = [
            'company_name' => 'Coders.lk',
            'company_email' => 'hello@coders.lk',
            'company_phone' => '+94 76 680 0942',
            'currency' => 'LKR',
            'invoice_terms' => 'Payment due within the agreed commercial terms.',
            'quotation_terms' => 'Quotation validity and delivery scope apply as documented.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'system']);
        }
    }
}
