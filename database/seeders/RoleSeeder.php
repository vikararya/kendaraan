<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// IMPORT SPATIE ROLE DAN PERMISSION
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Buat Role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $approverRole = Role::firstOrCreate(['name' => 'approver']);

        // Buat User Admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $admin->assignRole($adminRole);

        // Buat User Approver 1
        $approver1 = User::create([
            'name' => 'Approver Level 1',
            'email' => 'approver1@test.com',
            'password' => bcrypt('password'),
        ]);

        $approver1->assignRole($approverRole);

        // Buat User Approver 2
        $approver2 = User::create([
            'name' => 'Approver Level 2',
            'email' => 'approver2@test.com',
            'password' => bcrypt('password'),
        ]);

        $approver2->assignRole($approverRole);
    }
}
