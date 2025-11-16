<?php
// app/Models/ProgramBimbel.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramBimbel extends Model
{
    use HasFactory;

    protected $table = 'program_bimbel';

    protected $fillable = [
        'nama_program',
        'deskripsi',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'program_id');
    }

    public function paketTryout()
    {
        return $this->hasMany(PaketTryout::class, 'jenis_program_id');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'jenis_program_id');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'jenis_program_id');
    }

    public function paketSoal()
    {
        return $this->hasMany(PaketSoal::class, 'jenis_program_id');
    }
}