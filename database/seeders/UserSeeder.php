<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::unguard();

        // ADMIN (bisa login)
        User::updateOrCreate(
            ['email' => 'admin@laundry.test'],
            [
                'nama_lengkap' => 'Admin Laundry',
                'username' => 'admin',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'can_login' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // KARYAWAN 1 (tidak bisa login)
        User::updateOrCreate(
            ['email' => 'karyawan1@laundry.test'],
            [
                'nama_lengkap' => 'Karyawan 1',
                'username' => 'karyawan1',
                'password' => null,
                'role' => 'karyawan',
                'can_login' => false,
                'is_active' => true,
                'email_verified_at' => null,
            ]
        );

        // KARYAWAN 2 (tidak bisa login)
        User::updateOrCreate(
            ['email' => 'karyawan2@laundry.test'],
            [
                'nama_lengkap' => 'Karyawan 2',
                'username' => 'karyawan2',
                'password' => null,
                'role' => 'karyawan',
                'can_login' => false,
                'is_active' => true,
                'email_verified_at' => null,
            ]
        );

        User::reguard();
    }
}
