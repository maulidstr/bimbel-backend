<?php
// app/Http/Controllers/CBTAdmin/PaketSoalController.php

namespace App\Http\Controllers\CBTAdmin;

use App\Http\Controllers\Controller;
use App\Models\PaketSoal;
use App\Models\Soal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaketSoalController extends Controller
{
    public function dashboard()
    {
        $totalPaketSoal = PaketSoal::count();
        $totalSoal = Soal::count();
        $totalPengaduan = \App\Models\PengaduanSoal::count();
        $pengaduanPending = \App\Models\PengaduanSoal::where('status', 'pending')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'totalPaketSoal' => $totalPaketSoal,
                'totalSoal' => $totalSoal,
                'totalPengaduan' => $totalPengaduan,
                'pengaduanPending' => $pengaduanPending,
            ],
        ]);
    }

    public function index(Request $request)
    {
        $query = PaketSoal::with(['jenisProgram', 'soal']);

        // Filter by program
        if ($request->has('jenis_program') && $request->jenis_program) {
            $query->where('jenis_program_id', $request->jenis_program);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('nama_paket', 'like', '%' . $request->search . '%');
        }

        $paketSoal = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $paketSoal,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis_program_id' => 'required|exists:program_bimbel,id',
            'deskripsi' => 'nullable|string',
            'durasi_menit' => 'required|integer|min:1',
        ]);

        $paketSoal = PaketSoal::create([
            'nama_paket' => $request->nama_paket,
            'jenis_program_id' => $request->jenis_program_id,
            'dibuat_oleh' => Auth::id(),
            'deskripsi' => $request->deskripsi,
            'durasi_menit' => $request->durasi_menit,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Paket soal berhasil dibuat',
            'data' => $paketSoal->load('jenisProgram'),
        ], 201);
    }

    public function show($id)
    {
        $paketSoal = PaketSoal::with(['jenisProgram', 'soal.opsiJawaban'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $paketSoal,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis_program_id' => 'required|exists:program_bimbel,id',
            'deskripsi' => 'nullable|string',
            'durasi_menit' => 'required|integer|min:1',
        ]);

        $paketSoal = PaketSoal::findOrFail($id);
        $paketSoal->update($request->only([
            'nama_paket',
            'jenis_program_id',
            'deskripsi',
            'durasi_menit'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Paket soal berhasil diperbarui',
            'data' => $paketSoal->load('jenisProgram'),
        ]);
    }

    public function destroy($id)
    {
        $paketSoal = PaketSoal::findOrFail($id);
        $paketSoal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket soal berhasil dihapus',
        ]);
    }

    public function getSoalByPaket($id)
    {
        $soal = Soal::with('opsiJawaban')
            ->where('paket_id', $id)
            ->orderBy('nomor_urut')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $soal,
        ]);
    }
}