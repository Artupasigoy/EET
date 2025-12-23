<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin exists
        if (!User::where('email', 'admin@esignature.local')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@esignature.local',
                'password' => Hash::make('admin123'),
                'nik' => '1234567890123456',
                'role' => 'superuser',
                'is_active' => true,
            ]);
        }

        // Demo User
        if (!User::where('email', 'user@esignature.local')->exists()) {
            User::create([
                'name' => 'User Demo',
                'email' => 'user@esignature.local',
                'password' => Hash::make('user123'),
                'nik' => '9876543210123456',
                'role' => 'user',
                'is_active' => true,
            ]);
        }
    }
}
