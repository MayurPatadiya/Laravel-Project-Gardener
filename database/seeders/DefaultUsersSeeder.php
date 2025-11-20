<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DefaultUsersSeeder extends Seeder
{
    public function run()
    {
        // SUPER ADMIN
        User::updateOrCreate(
            ['email' => 'superadmin@garden.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'),
                'role' => 'superadmin',
                'phone' => '9876543210', // demo phone
            ]
        );

        // NORMAL ADMIN
        User::updateOrCreate(
            ['email' => 'admin@garden.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '9123456780', // demo phone
            ]
        );

        // GARDENER
        User::updateOrCreate(
            ['email' => 'gardener@garden.com'],
            [
                'name' => 'Gardener User',
                'password' => Hash::make('gardener123'),
                'role' => 'gardener',
                'phone' => '9988776655', // demo phone
            ]
        );
    }
}
