<?php
// app/Http/Controllers/CBTAdmin/SoalController.php

namespace App\Http\Controllers\CBTAdmin;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\OpsiJawaban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SoalController extends Controller
{
    public function index()
    {
        $soal = Soal::with(['paket', 'opsiJawaban'])
            ->orderBy('nomor_urut')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $soal,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id' => 'required|exists:paket_soal,id',
            'deskripsi' => 'required|string',
            'poin' => 'required|integer|min:1',
            'waktu_menit' => 'required|integer|min:1',
            'pembahasan' => 'nullable|string',
            'nomor_urut' => 'required|integer|min:1',
            'opsi_jawaban' => 'required|array|size:5',
            'opsi_jawaban.*.opsi' => 'required|in:A,B,C,D,E',
            'opsi_jawaban.*.teks' => 'required|string',
            'opsi_jawaban.*.is_correct' => 'required|boolean',
        ]);

        // Validasi: hanya ada 1 jawaban benar
        $correctCount = collect($request->opsi_jawaban)
            ->where('is_correct', true)
            ->count();

        if ($correctCount !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Harus ada tepat 1 jawaban yang benar',
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Buat soal
            $soal = Soal::create([
                'paket_id' => $request->paket_id,
                'deskripsi' => $request->deskripsi,
                'poin' => $request->poin,
                'waktu_menit' => $request->waktu_menit,
                'pembahasan' => $request->pembahasan,
                'nomor_urut' => $request->nomor_urut,
            ]);

            // Buat opsi jawaban
            foreach ($request->opsi_jawaban as $opsi) {
                OpsiJawaban::create([
                    'soal_id' => $soal->id,
                    'opsi' => $opsi['opsi'],
                    'teks' => $opsi['teks'],
                    'is_correct' => $opsi['is_correct'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Soal berhasil ditambahkan',
                'data' => $soal->load('opsiJawaban'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan soal: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $soal = Soal::with(['paket', 'opsiJawaban'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $soal,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'paket_id' => 'required|exists:paket_soal,id',
            'deskripsi' => 'required|string',
            'poin' => 'required|integer|min:1',
            'waktu_menit' => 'required|integer|min:1',
            'pembahasan' => 'nullable|string',
            'nomor_urut' => 'required|integer|min:1',
            'opsi_jawaban' => 'required|array|size:5',
            'opsi_jawaban.*.opsi' => 'required|in:A,B,C,D,E',
            'opsi_jawaban.*.teks' => 'required|string',
            'opsi_jawaban.*.is_correct' => 'required|boolean',
        ]);

        // Validasi: hanya ada 1 jawaban benar
        $correctCount = collect($request->opsi_jawaban)
            ->where('is_correct', true)
            ->count();

        if ($correctCount !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Harus ada tepat 1 jawaban yang benar',
            ], 422);
        }

        DB::beginTransaction();
        try {
            $soal = Soal::findOrFail($id);

            // Update soal
            $soal->update([
                'paket_id' => $request->paket_id,
                'deskripsi' => $request->deskripsi,
                'poin' => $request->poin,
                'waktu_menit' => $request->waktu_menit,
                'pembahasan' => $request->pembahasan,
                'nomor_urut' => $request->nomor_urut,
            ]);

            // Hapus opsi lama
            $soal->opsiJawaban()->delete();

            // Buat opsi baru
            foreach ($request->opsi_jawaban as $opsi) {
                OpsiJawaban::create([
                    'soal_id' => $soal->id,
                    'opsi' => $opsi['opsi'],
                    'teks' => $opsi['teks'],
                    'is_correct' => $opsi['is_correct'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Soal berhasil diperbarui',
                'data' => $soal->load('opsiJawaban'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui soal: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $soal = Soal::findOrFail($id);
        $soal->delete();

        return response()->json([
            'success' => true,
            'message' => 'Soal berhasil dihapus',
        ]);
    }

    public function addOpsi(Request $request, $id)
    {
        $request->validate([
            'opsi' => 'required|in:A,B,C,D,E',
            'teks' => 'required|string',
            'is_correct' => 'required|boolean',
        ]);

        $soal = Soal::findOrFail($id);

        $opsiJawaban = OpsiJawaban::create([
            'soal_id' => $soal->id,
            'opsi' => $request->opsi,
            'teks' => $request->teks,
            'is_correct' => $request->is_correct,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Opsi jawaban berhasil ditambahkan',
            'data' => $opsiJawaban,
        ], 201);
    }

    public function updateOpsi(Request $request, $soalId, $opsiId)
    {
        $request->validate([
            'opsi' => 'required|in:A,B,C,D,E',
            'teks' => 'required|string',
            'is_correct' => 'required|boolean',
        ]);

        $opsiJawaban = OpsiJawaban::where('soal_id', $soalId)
            ->where('id', $opsiId)
            ->firstOrFail();

        $opsiJawaban->update($request->only(['opsi', 'teks', 'is_correct']));

        return response()->json([
            'success' => true,
            'message' => 'Opsi jawaban berhasil diperbarui',
            'data' => $opsiJawaban,
        ]);
    }

    public function deleteOpsi($soalId, $opsiId)
    {
        $opsiJawaban = OpsiJawaban::where('soal_id', $soalId)
            ->where('id', $opsiId)
            ->firstOrFail();

        $opsiJawaban->delete();

        return response()->json([
            'success' => true,
            'message' => 'Opsi jawaban berhasil dihapus',
        ]);
    }
}