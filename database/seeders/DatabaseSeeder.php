<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'student@catsu.edu.ph'],
            [
                'name' => 'Test Student',
                'password' => Hash::make('password123'),
                'role' => 'student',
            ]
        );

        User::updateOrCreate(
            ['email' => 'faculty@catsu.edu.ph'],
            [
                'name' => 'Test Faculty',
                'password' => Hash::make('password123'),
                'role' => 'faculty',
            ]
        );
    }
}