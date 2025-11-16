<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProgramBimbel;

class ProgramBimbelSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'nama_program' => 'UTBK',
                'deskripsi' => 'Program persiapan UTBK SBMPTN',
            ],
            [
                'nama_program' => 'CPNS',
                'deskripsi' => 'Program persiapan tes CPNS',
            ],
            [
                'nama_program' => 'SKD',
                'deskripsi' => 'Program persiapan Seleksi Kompetensi Dasar',
            ],
        ];

        foreach ($programs as $program) {
            ProgramBimbel::firstOrCreate(
                ['nama_program' => $program['nama_program']],
                $program
            );
        }
    }
}