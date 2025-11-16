<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    protected $fillable = [
        'nama',
        'tanggal',
        'tipe',
        'jenis_program_id',
        'link_zoom',
        'lokasi',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function jenisProgram()
    {
        return $this->belongsTo(ProgramBimbel::class, 'jenis_program_id');
    }
}