<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $role = Role::create(['name' => 'Administrator']);
        Role::create(['name' => 'Staff']);

        $permission = Permission::create(['name' => 'Manage Roles']);
        Permission::create(['name' => 'Create Role']);
        Permission::create(['name' => 'Edit Role']);
        Permission::create(['name' => 'Delete Role']);

        Permission::create(['name' => 'Manage Users']);
        Permission::create(['name' => 'Create User']);
        Permission::create(['name' => 'Edit User']);
        Permission::create(['name' => 'Delete User']);

        Permission::create(['name' => 'Manage Categories']);
        Permission::create(['name' => 'Create Category']);
        Permission::create(['name' => 'Edit Category']);
        Permission::create(['name' => 'Delete Category']);

        Permission::create(['name' => 'Manage Items']);
        Permission::create(['name' => 'Create Item']);
        Permission::create(['name' => 'Edit Item']);
        Permission::create(['name' => 'Delete Item']);

        $permission->assignRole($role);
    }
}
