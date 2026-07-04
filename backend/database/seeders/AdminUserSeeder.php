<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@classifieds.test'],
            [
                'name' => 'Admin',
                'phone' => '+201000000000',
                'phone_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'type' => UserType::Individual,
                'is_verified' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
