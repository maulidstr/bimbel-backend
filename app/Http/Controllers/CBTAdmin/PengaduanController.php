<?php
// app/Http/Controllers/CBTAdmin/PengaduanController.php

namespace App\Http\Controllers\CBTAdmin;

use App\Http\Controllers\Controller;
use App\Models\PengaduanSoal;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduan = PengaduanSoal::with(['siswa.user', 'soal'])
            ->orderBy('status', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pengaduan,
        ]);
    }

    public function show($id)
    {
        $pengaduan = PengaduanSoal::with(['siswa.user', 'soal.opsiJawaban'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $pengaduan,
        ]);
    }

    public function tanggapi(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string',
        ]);

        $pengaduan = PengaduanSoal::findOrFail($id);
        $pengaduan->update([
            'tanggapan' => $request->tanggapan,
            'status' => 'ditanggapi',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tanggapan berhasil dikirim',
            'data' => $pengaduan->load(['siswa.user', 'soal']),
        ]);
    }
}