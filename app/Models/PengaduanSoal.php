<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaduanSoal extends Model
{
    use HasFactory;

    protected $table = 'pengaduan_soal';

    protected $fillable = [
        'siswa_id',
        'soal_id',
        'isi_laporan',
        'tanggapan',
        'status',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }
}