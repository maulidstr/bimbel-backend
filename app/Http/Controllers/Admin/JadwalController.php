<?php
// app/Http/Controllers/Admin/JadwalController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with('jenisProgram')
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $jadwal,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tipe' => 'required|in:tryout,kelas',
            'jenis_program_id' => 'required|exists:program_bimbel,id',
            'link_zoom' => 'nullable|url',
            'lokasi' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $jadwal = Jadwal::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil ditambahkan',
            'data' => $jadwal->load('jenisProgram'),
        ], 201);
    }

    public function show($id)
    {
        $jadwal = Jadwal::with('jenisProgram')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $jadwal,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tipe' => 'required|in:tryout,kelas',
            'jenis_program_id' => 'required|exists:program_bimbel,id',
            'link_zoom' => 'nullable|url',
            'lokasi' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil diperbarui',
            'data' => $jadwal->load('jenisProgram'),
        ]);
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil dihapus',
        ]);
    }

    public function getByProgram($programId)
    {
        $jadwal = Jadwal::where('jenis_program_id', $programId)
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $jadwal,
        ]);
    }
}