<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@rentalpro.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@123'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'manager@rentalpro.com'],
            [
                'name' => 'Manager',
                'password' => Hash::make('Manager@123'),
                'role' => User::ROLE_MANAGER,
            ]
        );
    }
}
