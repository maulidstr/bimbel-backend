<?php
// app/Http/Controllers/Admin/PaketController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketTryout;
use App\Models\ProgramBimbel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = PaketTryout::with(['jenisProgram', 'materi', 'siswa'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pakets,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_program_id' => 'required|exists:program_bimbel,id',
            'deskripsi' => 'nullable|string',
        ]);

        $paket = PaketTryout::create([
            'nama' => $request->nama,
            'jenis_program_id' => $request->jenis_program_id,
            'created_by' => Auth::id(),
            'deskripsi' => $request->deskripsi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil dibuat',
            'data' => $paket->load('jenisProgram'),
        ], 201);
    }

    public function show($id)
    {
        $paket = PaketTryout::with(['jenisProgram', 'materi', 'siswa.user'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $paket,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_program_id' => 'required|exists:program_bimbel,id',
            'deskripsi' => 'nullable|string',
        ]);

        $paket = PaketTryout::findOrFail($id);
        $paket->update($request->only(['nama', 'jenis_program_id', 'deskripsi']));

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil diperbarui',
            'data' => $paket->load('jenisProgram'),
        ]);
    }

    public function destroy($id)
    {
        $paket = PaketTryout::findOrFail($id);
        $paket->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil dihapus',
        ]);
    }

    public function assignSiswa(Request $request, $id)
    {
        $request->validate([
            'siswa_ids' => 'required|array',
            'siswa_ids.*' => 'exists:siswa,id',
        ]);

        $paket = PaketTryout::findOrFail($id);
        
        // Sync siswa (akan replace yang lama)
        $paket->siswa()->syncWithoutDetaching($request->siswa_ids);

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil di-assign ke siswa',
        ]);
    }

    public function unassignSiswa($paketId, $siswaId)
    {
        $paket = PaketTryout::findOrFail($paketId);
        $paket->siswa()->detach($siswaId);

        return response()->json([
            'success' => true,
            'message' => 'Siswa berhasil di-unassign dari paket',
        ]);
    }

    public function getSiswaByPaket($id)
    {
        $paket = PaketTryout::with(['siswa.user', 'siswa.program'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $paket->siswa,
        ]);
    }
}