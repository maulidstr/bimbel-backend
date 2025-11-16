<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembimbing extends Model
{
    use HasFactory;

    protected $table = 'pembimbing';

    protected $fillable = [
        'nama',
        'kontak',
        'email',
        'keahlian',
    ];

    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_pembimbing', 'pembimbing_id', 'kelas_id')
            ->withTimestamps();
    }
}