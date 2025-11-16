<?php
// app/Http/Controllers/Student/MataPelajaranController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\PaketTryout;
use App\Models\Materi;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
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

        // Ambil paket yang di-assign ke siswa
        $pakets = PaketTryout::whereHas('siswa', function($query) use ($siswa) {
            $query->where('siswa.id', $siswa->id);
        })
        ->with(['jenisProgram'])
        ->withCount('materi')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $pakets,
        ]);
    }

    public function show(Request $request, $paketId)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        // Validasi akses siswa ke paket ini
        $paket = PaketTryout::whereHas('siswa', function($query) use ($siswa) {
            $query->where('siswa.id', $siswa->id);
        })
        ->with('jenisProgram')
        ->findOrFail($paketId);

        return response()->json([
            'success' => true,
            'data' => $paket,
        ]);
    }

    public function getMateri(Request $request, $paketId)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        // Validasi akses siswa ke paket ini
        $paket = PaketTryout::whereHas('siswa', function($query) use ($siswa) {
            $query->where('siswa.id', $siswa->id);
        })->findOrFail($paketId);

        // Ambil materi
        $materi = Materi::where('paket_id', $paketId)
            ->orderBy('urutan')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $materi,
        ]);
    }
}