<?php
// app/Http/Controllers/Admin/FeedbackController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedback = Feedback::with(['siswa.user', 'admin'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $feedback,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'komentar' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $feedback = Feedback::create([
            'siswa_id' => $request->siswa_id,
            'admin_id' => Auth::id(),
            'komentar' => $request->komentar,
            'tanggal' => $request->tanggal,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Feedback berhasil ditambahkan',
            'data' => $feedback->load(['siswa.user', 'admin']),
        ], 201);
    }

    public function show($id)
    {
        $feedback = Feedback::with(['siswa.user', 'admin'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $feedback,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'komentar' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $feedback = Feedback::findOrFail($id);
        $feedback->update($request->only(['siswa_id', 'komentar', 'tanggal']));

        return response()->json([
            'success' => true,
            'message' => 'Feedback berhasil diperbarui',
            'data' => $feedback->load(['siswa.user', 'admin']),
        ]);
    }

    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return response()->json([
            'success' => true,
            'message' => 'Feedback berhasil dihapus',
        ]);
    }

    public function getBySiswa($siswaId)
    {
        $feedback = Feedback::with('admin')
            ->where('siswa_id', $siswaId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $feedback,
        ]);
    }
}