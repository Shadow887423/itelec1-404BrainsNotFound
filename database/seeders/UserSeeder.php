<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed sample CCS laboratory staff and admin accounts for local development.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'CCS Lab Admin',
                'email' => 'admin@ccs.local',
                'role' => 'admin',
            ],
            [
                'name' => 'CCS Lab Staff',
                'email' => 'staff@ccs.local',
                'role' => 'staff',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
