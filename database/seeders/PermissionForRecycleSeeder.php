<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionForRecycleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Permission::create(['name' => 'Audit & Restore']);
        Permission::create(['name' => 'Users Restore']);
        Permission::create(['name' => 'Roles Restore']);
        Permission::create(['name' => 'Transactions Restore']);
        Permission::create(['name' => 'Categories Restore']);
        Permission::create(['name' => 'Items Restore']);
    }
}
