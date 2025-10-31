<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user@sog.com'],
            [
                'name' => 'User',
                'password' => Hash::make('user'),
                'role' => 'user',
            ]
        );
    }
}