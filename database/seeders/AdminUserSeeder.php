<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::factory()->create([
            'email' => 'admin@admin.com',
            'password' => bcrypt('qweqwe123')
        ]);
        $adminUser->assignRole('Administrator');
    }
}
