<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Available Roles
     */

    /**
     * Modules
     */
    private array $permissions = [
        'user',
        'role',
        'permission',
        'appointment',
        'department',
        'doctor',
        'employee',
        'hr',
        'identity',
        'invoice',
        'medical-record',
        'patient',
        'payment',
        'pharmacy',
        'prescription',
        'request',
        'dashboard',
        'authorization',
    ];


    /**
     * Role => Modules
     */
    private array $rolePermissions = [
        'super_admin' => ['*'],
    ];

    /**
     * CRUD Actions
     */
    private array $actions = [
        'index',
        'store',
        'show',
        'update',
        'delete',
    ];


    private array $sideBarpermissions = [
        'view-dashboard',

        'view-users',
        'view-roles',
        'view-permissions',

        'view-departments',
        'view-appointments',
        'view-employees',

        'view-patients',
        'view-medical-records',
        'view-prescriptions',

        'view-medicines',
        'view-requests',

        'view-invoices',
        'view-payments',

        'view-team',
    ];


    private array $roles = [
        'super_admin',
    ];

    private array $superAdminPermissions = [
        'manage-roles',
        'manage-permissions',
    ];

    private string $hospitalManagerRole = 'hospital_manager';

    private array $hospitalManagerPermissions = [
        'view-dashboard',
        'view-users',


        'view-employees',
        'view-departments',

        'view-appointments',
        'view-patients',

        'view-invoices',
        'view-payments',

        'view-medical-records',
        'view-prescriptions',


        // prescription
        'index-prescription',
        'show-prescription',
        'store-prescription',
        'update-prescription',
        'delete-prescription',

        // Medical Record
        'index-medical-record',
        'show-medical-record',
        'store-medical-record',
        'update-medical-record',
        'delete-medical-record',

        // User
        'index-user',
        'show-user',
        'store-user',
        'update-user',
        'delete-user',

        // Employees
        'index-employee',
        'show-employee',
        'store-employee',
        'update-employee',
        'delete-employee',

        // Departments
        'index-department',
        'show-department',
        'store-department',
        'update-department',
        'delete-department',

        // Appointments
        'index-appointment',
        'show-appointment',

        // Patients
        'index-patient',
        'show-patient',

        // Invoices
        'index-invoice',
        'show-invoice',

        // Payments
        'index-payment',
        'show-payment',

        'view-team',
    ];




    public function run(): void
    {
        app(\Spatie\Permission\PermissionRegistrar::class)
            ->forgetCachedPermissions();

        $this->createRoles();

        $this->createPermissions();

        $this->createSideBarPermissions();

        $this->superAdminPermissions();

        $this->createHospitalManagerAccess();

        $this->syncRolePermissions();

        $this->assignSuperAdminRole();

        app(\Spatie\Permission\PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }


    /**
     * --------------------------------------------------------------------------
     * Roles
     * --------------------------------------------------------------------------
     */

    private function createSideBarPermissions(): void
    {

        foreach ($this->sideBarpermissions as $permission) {

            Permission::firstOrCreate([
                'name'       => strtolower($permission),
                'guard_name' => 'api',
            ]);
        }
    }

    private function superAdminPermissions(): void
    {
        foreach ($this->superAdminPermissions as $permission) {

            Permission::firstOrCreate([
                'name'       => strtolower($permission),
                'guard_name' => 'api',
            ]);
        }
    }

    private function createHospitalManagerAccess(): void
    {
        $role = Role::firstOrCreate([
            'name' => $this->hospitalManagerRole,
            'guard_name' => 'api',
        ]);

        $role->givePermissionTo(
            $this->hospitalManagerPermissions
        );
    }

    private function createRoles(): void
    {
        foreach ($this->roles as $role) {

            Role::firstOrCreate([
                'name'       => strtolower($role),
                'guard_name' => 'api',
            ]);
        }
    }

    /**
     * --------------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------------
     */

    private function createPermissions(): void
    {
        foreach ($this->permissions as $module) {

            foreach ($this->actions as $action) {

                Permission::firstOrCreate([
                    'name'       => "{$action}-" . strtolower($module),
                    'guard_name' => 'api',
                ]);
            }
        }
    }

    /**
     * --------------------------------------------------------------------------
     * Sync Role Permissions
     * --------------------------------------------------------------------------
     */


    private function syncRolePermissions(): void
    {
        foreach ($this->rolePermissions as $roleName => $modules) {

            $role = Role::where('name', strtolower($roleName))
                ->where('guard_name', 'api')
                ->first();

            if (! $role) {
                continue;
            }

            if (in_array('*', $modules, true)) {

                $role->syncPermissions(
                    Permission::where('guard_name', 'api')->get()
                );

                continue;
            }

            $permissions = [];

            foreach ($modules as $module) {
                foreach ($this->actions as $action) {
                    $permissions[] = "{$action}-{$module}";
                }
            }

            $role->syncPermissions($permissions);
        }
    }


    /**
     * --------------------------------------------------------------------------
     * Assign Role To User
     * --------------------------------------------------------------------------
     */

    private function assignSuperAdminRole(): void
    {
        $user = User::where('email', 'super_admin@gmail.com')->first();

        if (! $user) {
            return;
        }

        $user->assignRole('super_admin');
    }
}
