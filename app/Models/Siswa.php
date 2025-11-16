<?php
// app/Models/Siswa.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'program_id',
        'total_kehadiran',
        'skor_tryout_terakhir',
        'no_telepon',
        'alamat',
    ];

    protected $casts = [
        'skor_tryout_terakhir' => 'decimal:2',
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(ProgramBimbel::class, 'program_id');
    }

    public function paketTryout()
    {
        return $this->belongsToMany(PaketTryout::class, 'paket_siswa', 'siswa_id', 'paket_id')
            ->withTimestamps();
    }

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_siswa', 'siswa_id', 'kelas_id')
            ->withTimestamps();
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    public function jawabanSiswa()
    {
        return $this->hasMany(JawabanSiswa::class);
    }

    public function hasilTryout()
    {
        return $this->hasMany(HasilTryout::class);
    }

    public function pengaduanSoal()
    {
        return $this->hasMany(PengaduanSoal::class);
    }
}