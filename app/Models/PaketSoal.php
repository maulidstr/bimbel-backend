<?php
// app/Models/PaketSoal.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketSoal extends Model
{
    use HasFactory;

    protected $table = 'paket_soal';

    protected $fillable = [
        'nama_paket',
        'jenis_program_id',
        'dibuat_oleh',
        'deskripsi',
        'durasi_menit',
    ];

    public function jenisProgram()
    {
        return $this->belongsTo(ProgramBimbel::class, 'jenis_program_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function soal()
    {
        return $this->hasMany(Soal::class, 'paket_id');
    }

    public function hasilTryout()
    {
        return $this->hasMany(HasilTryout::class, 'paket_id');
    }
}