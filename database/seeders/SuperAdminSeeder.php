<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@sog.com'],
            [
                'name' => 'Superadmin',
                'password' => Hash::make('superadmin'),
                'role' => 'superadmin',
            ]
        );
    }
}