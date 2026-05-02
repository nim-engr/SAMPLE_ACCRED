<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin.accred@snsu.edu.ph'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('123456789'),
                'role' => 'super_admin',
            ]
        );
    }
}