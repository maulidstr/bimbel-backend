<?php
// app/Models/Materi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $fillable = [
        'nama',
        'jenis',
        'link',
        'paket_id',
        'urutan',
        'deskripsi',
    ];

    public function paket()
    {
        return $this->belongsTo(PaketTryout::class, 'paket_id');
    }
}