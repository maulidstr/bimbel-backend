<?php
// app/Models/PaketTryout.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketTryout extends Model
{
    use HasFactory;

    protected $table = 'paket_tryout';

    protected $fillable = [
        'nama',
        'jenis_program_id',
        'created_by',
        'deskripsi',
    ];

    public function jenisProgram()
    {
        return $this->belongsTo(ProgramBimbel::class, 'jenis_program_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'paket_siswa', 'paket_id', 'siswa_id')
            ->withTimestamps();
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'paket_id');
    }
}