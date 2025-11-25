<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\UserRole;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::firstOrCreate(
        //     ['email' => 'test@example.com'],
        //     [
        //         'name' => 'Test User',
        //         'password' => 'password',
        //         'email_verified_at' => now(),
        //     ]
        // );

        // Create the Super Admin
        // User::factory()->create([
        //     'name' => 'System Admin',
        //     'email' => 'admin@amail.com',
        //     'password' => Hash::make('password123'),
        //     'role' => UserRole::ADMIN,
        // ]);
        User::updateOrCreate(
            ['email' => 'admin@amail.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123'),
                'role' => UserRole::ADMIN,
            ]
            );
            User::updateOrCreate(
                ['email' => 'manager@amail.com'],
                [
                    'name' => 'Manager User',
                    'password' => Hash::make('password123'),
                    'role' => UserRole::MANAGER,
                ]
            );


        // Create a Manager user
        // User::factory()->create([
        //     'name' => 'Manager User',
        //     'email' => 'manager@amail.com',
        //     'password' => Hash::make('password123'),
        //     'role' => UserRole::MANAGER,
        // ]);
        User::factory()->create([
            'name' => 'Viewer User',
            'email' => 'viewer@amail.com',
            'password' => Hash::make('password123'),
            'role' => UserRole::VIEWER,
        ]);
    }
}
