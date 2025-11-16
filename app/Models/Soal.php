<?php
// app/Models/Soal.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;

    protected $table = 'soal';

    protected $fillable = [
        'paket_id',
        'deskripsi',
        'poin',
        'waktu_menit',
        'pembahasan',
        'nomor_urut',
    ];

    public function paket()
    {
        return $this->belongsTo(PaketSoal::class, 'paket_id');
    }

    public function opsiJawaban()
    {
        return $this->hasMany(OpsiJawaban::class, 'soal_id')->orderBy('opsi');
    }

    public function jawabanSiswa()
    {
        return $this->hasMany(JawabanSiswa::class);
    }

    public function pengaduan()
    {
        return $this->hasMany(PengaduanSoal::class);
    }
}