<?php
// app/Http/Controllers/Admin/MateriController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index()
    {
        $materi = Materi::with('paket')->orderBy('urutan')->get();

        return response()->json([
            'success' => true,
            'data' => $materi,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:video,pdf',
            'link' => 'required|string',
            'paket_id' => 'required|exists:paket_tryout,id',
            'urutan' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $materi = Materi::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil ditambahkan',
            'data' => $materi->load('paket'),
        ], 201);
    }

    public function show($id)
    {
        $materi = Materi::with('paket')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $materi,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:video,pdf',
            'link' => 'required|string',
            'paket_id' => 'required|exists:paket_tryout,id',
            'urutan' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        $materi = Materi::findOrFail($id);
        $materi->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil diperbarui',
            'data' => $materi->load('paket'),
        ]);
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);
        
        // Hapus file jika ada
        if ($materi->jenis === 'pdf' && Storage::exists($materi->link)) {
            Storage::delete($materi->link);
        }
        
        $materi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil dihapus',
        ]);
    }

    public function uploadPdf(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf|max:10240', // Max 10MB
        ]);

        $file = $request->file('file');
        $path = $file->store('materi/pdf', 'public');

        return response()->json([
            'success' => true,
            'message' => 'File berhasil diupload',
            'data' => [
                'path' => $path,
                'url' => Storage::url($path),
            ],
        ]);
    }

    public function download($filename)
    {
        $path = 'materi/pdf/' . $filename;
        
        if (!Storage::exists($path)) {
            abort(404);
        }

        return Storage::download($path);
    }
}