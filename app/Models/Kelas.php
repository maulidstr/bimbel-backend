<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'jenis_program_id',
        'deskripsi',
    ];

    public function jenisProgram()
    {
        return $this->belongsTo(ProgramBimbel::class, 'jenis_program_id');
    }

    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'kelas_siswa', 'kelas_id', 'siswa_id')
            ->withTimestamps();
    }

    public function pembimbing()
    {
        return $this->belongsToMany(Pembimbing::class, 'kelas_pembimbing', 'kelas_id', 'pembimbing_id')
            ->withTimestamps();
    }
}