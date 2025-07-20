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
            'status' => true,
        ]);

        // Create the base user if it doesn't exist
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Dummy User',
                'password' => Hash::make('password'),
            ]
        );

        $user->assignRole($userRole);
        $user->fields()->create([
            'username' => 'dummyuser',
            'phone' => '0987654321',
            'status' => true,
        ]);

        // Create 5 additional dummy users
        $dummyUsers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'username' => 'john_doe',
                'phone' => '1111111111',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'username' => 'jane_smith',
                'phone' => '2222222222',
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'username' => 'alice_j',
                'phone' => '3333333333',
            ],
            [
                'name' => 'Bob Brown',
                'email' => 'bob@example.com',
                'username' => 'bob_brown',
                'phone' => '4444444444',
            ],
            [
                'name' => 'Charlie Davis',
                'email' => 'charlie@example.com',
                'username' => 'charlie_d',
                'phone' => '5555555555',
            ],
        ];

        foreach ($dummyUsers as $data) {
            $newUser = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                ]
            );

            $newUser->assignRole($userRole);
            $newUser->fields()->create([
                'username' => $data['username'],
                'phone' => $data['phone'],
                'status' => true,
            ]);
        }
    }
}
