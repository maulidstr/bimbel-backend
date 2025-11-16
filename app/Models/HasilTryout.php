<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilTryout extends Model
{
    use HasFactory;

    protected $table = 'hasil_tryout';

    protected $fillable = [
        'siswa_id',
        'paket_id',
        'total_benar',
        'total_salah',
        'total_kosong',
        'skor',
        'waktu_mulai',
        'waktu_selesai',
        'is_selesai',
    ];

    protected $casts = [
        'skor' => 'decimal:2',
        'is_selesai' => 'boolean',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function paket()
    {
        return $this->belongsTo(PaketSoal::class, 'paket_id');
    }
}