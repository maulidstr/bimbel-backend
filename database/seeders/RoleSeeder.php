<?php
// database/seeders/RoleSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin_manajemen'],
            ['name' => 'admin_pembuat_soal'],
            ['name' => 'siswa'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate($role);
        }
    }
}