<?php
// app/Console/Commands/SetupBimbel.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SetupBimbel extends Command
{
    protected $signature = 'bimbel:setup';
    protected $description = 'Setup aplikasi bimbel (migrate + seed)';

    public function handle()
    {
        $this->info('🚀 Memulai setup aplikasi bimbel...');

        $this->info('📦 Menjalankan migrasi database...');
        Artisan::call('migrate:fresh');
        $this->info(Artisan::output());

        $this->info('🌱 Menjalankan seeder...');
        Artisan::call('db:seed');
        $this->info(Artisan::output());

        $this->info('✅ Setup selesai!');
        $this->info('');
        $this->info('Login credentials:');
        $this->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin Manajemen', 'admin@bimbel.com', 'password123'],
                ['Admin CBT', 'cbtadmin@bimbel.com', 'password123'],
                ['Siswa', 'siswa@bimbel.com', 'password123'],
            ]
        );
    }
}