<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\ENUMS\UserRole;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@tallermau.com'],
            [
                'name' => 'Adminmau',
                'password' => Hash::make('taller20526!'),
                'role' => UserRole::ADMIN->value,
            ]
        );
    }
}
