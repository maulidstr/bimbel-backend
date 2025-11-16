<?php
// app/Http/Controllers/Student/KelasController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan',
            ], 404);
        }

        // Ambil jadwal kelas yang upcoming (dari sekarang sampai 7 hari ke depan)
        $kelas = Jadwal::where('jenis_program_id', $siswa->program_id)
            ->where('tipe', 'kelas')
            ->where('tanggal', '>=', now())
            ->where('tanggal', '<=', now()->addDays(7))
            ->with('jenisProgram')
            ->orderBy('tanggal')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $kelas,
        ]);
    }
}