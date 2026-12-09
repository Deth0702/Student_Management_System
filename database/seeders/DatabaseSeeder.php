<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * IMPORTANT: change these passwords right after the first login.
     */
    public function run(): void
    {
        $users = [
            ['Administrator', 'admin@example.com', User::ROLE_ADMIN],
            ['Teacher', 'teacher@example.com', User::ROLE_TEACHER],
            ['Accountant', 'accountant@example.com', User::ROLE_ACCOUNTANT],
        ];

        foreach ($users as [$name, $email, $role]) {
            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => 'ChangeMe@123',
                    'role' => $role,
                ]
            );
        }
    }
}
