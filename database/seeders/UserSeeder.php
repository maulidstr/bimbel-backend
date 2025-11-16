<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Siswa;
use App\Models\ProgramBimbel;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Manajemen
        $adminManajemen = Role::where('name', 'admin_manajemen')->first();
        User::firstOrCreate(
            ['email' => 'admin@bimbel.com'],
            [
                'name' => 'Admin Manajemen',
                'password' => Hash::make('password123'),
                'role_id' => $adminManajemen->id,
            ]
        );

        // Admin Pembuat Soal
        $adminSoal = Role::where('name', 'admin_pembuat_soal')->first();
        User::firstOrCreate(
            ['email' => 'cbtadmin@bimbel.com'],
            [
                'name' => 'Admin CBT',
                'password' => Hash::make('password123'),
                'role_id' => $adminSoal->id,
            ]
        );

        // Siswa Demo
        $siswaRole = Role::where('name', 'siswa')->first();
        $programUTBK = ProgramBimbel::where('nama_program', 'UTBK')->first();

        $siswaUser = User::firstOrCreate(
            ['email' => 'siswa@bimbel.com'],
            [
                'name' => 'Siswa Demo',
                'password' => Hash::make('password123'),
                'role_id' => $siswaRole->id,
            ]
        );

        // Create siswa profile
        Siswa::firstOrCreate(
            ['user_id' => $siswaUser->id],
            [
                'program_id' => $programUTBK->id,
                'total_kehadiran' => 0,
                'no_telepon' => '081234567890',
                'alamat' => 'Jakarta',
            ]
        );
    }
}