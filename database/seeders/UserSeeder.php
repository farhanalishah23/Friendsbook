<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Get the roles that were already seeded
        $adminRole = Role::where('name', 'admin')->first();
        $userRole = Role::where('name', 'user')->first();

        // Create the admin user if it doesn't exist
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // Assign the admin role to the admin user
        $admin->assignRole($adminRole);
        $admin->fields()->create([
            'phone' => '1234567890',
            'status' => 'active',
        ]);

        // Create the user user if it doesn't exist
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Dummy User',
                'password' => Hash::make('password'),
            ]
        );
        // Assign the user role to the user user
        $user->assignRole($userRole);
        $user->fields()->create([
            'username' => 'dummyuser',
            'phone' => '0987654321',
            'status' => 'active',
        ]);
    }
}
