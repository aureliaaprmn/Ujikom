<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FixAdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Update existing admin user or create if not exists
        User::updateOrCreate(
            ['email' => 'admin.sekolah.test@gmail.com'],
            [
                'name' => 'Admin Sekolah',
                'username' => 'adminsekolah',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin user has been updated/created successfully!');
    }
}
