<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Employee
        $emp = User::create([
            'name' => 'Karyawan Test',
            'email' => 'karyawan@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        \App\Models\Karyawan::create([
            'user_id' => $emp->id,
            'nik' => '123456789',
            'jabatan' => 'Staff',
            'no_hp' => '081234567890',
        ]);

        // Default Office / Kantor
        \App\Models\Kantor::create([
            'nama_kantor' => 'Kantor Pusat',
            'latitude' => -6.2088, // Example: Jakarta
            'longitude' => 106.8456,
            'radius' => 50, // 50 meters
            'alamat' => 'Jl. Jend. Sudirman, Jakarta'
        ]);
    }
}
