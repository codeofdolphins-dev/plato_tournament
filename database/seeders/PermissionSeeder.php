<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'Create User', 'module' => 'User'],
            ['name' => 'Edit User', 'module' => 'User'],
            ['name' => 'View User', 'module' => 'User'],
            ['name' => 'Delete User', 'module' => 'User'],
            

            ['name' => 'Create Role', 'module' => 'Roles'],
            ['name' => 'Edit Role', 'module' => 'Roles'],
            ['name' => 'View Role', 'module' => 'Roles'],
            ['name' => 'Delete Role', 'module' => 'Roles'],

            ['name' => 'Create Permission', 'module' => 'Permissions'],
            ['name' => 'Edit Permission', 'module' => 'Permissions'],
            ['name' => 'View Permission', 'module' => 'Permissions'],
            ['name' => 'Delete Permission', 'module' => 'Permissions'],
            ['name' => 'Assign Permission', 'module' => 'Permissions'],
            
            ['name' => 'Create Invoice', 'module' => 'Invoices'],
            ['name' => 'Edit Invoice', 'module' => 'Invoices'],
            ['name' => 'View Invoice', 'module' => 'Invoices'],
            ['name' => 'Delete Invoice', 'module' => 'Invoices'],

            ['name' => 'Create Template', 'module' => 'Email Templates'],
            ['name' => 'Edit Template', 'module' => 'Email Templates'],
            ['name' => 'View Template', 'module' => 'Email Templates'],
            ['name' => 'Delete Template', 'module' => 'Email Templates'],

            ['name' => 'View Dashboard', 'module' => 'Dashboard'],

            ['name' => 'Create Fight Master', 'module' => 'Dashboard'],
            ['name' => 'Delete Fight Master', 'module' => 'Dashboard'],
            ['name' => 'Edit Fight Master', 'module' => 'Dashboard'],
            ['name' => 'Fight Master', 'module' => 'Dashboard'],
            ['name' => 'View Fight Master', 'module' => 'Dashboard'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => 'web',
                ],
                [
                    'module' => $permission['module'],
                ]
            );
        }
    }
}
