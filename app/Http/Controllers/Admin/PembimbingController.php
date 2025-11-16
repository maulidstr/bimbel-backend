<?php
// app/Http/Controllers/Admin/PembimbingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembimbing;
use Illuminate\Http\Request;

class PembimbingController extends Controller
{
    public function index()
    {
        $pembimbing = Pembimbing::with('kelas')->get();

        return response()->json([
            'success' => true,
            'data' => $pembimbing,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:20',
            'email' => 'required|email|unique:pembimbing,email',
            'keahlian' => 'nullable|string',
        ]);

        $pembimbing = Pembimbing::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pembimbing berhasil ditambahkan',
            'data' => $pembimbing,
        ], 201);
    }

    public function show($id)
    {
        $pembimbing = Pembimbing::with('kelas')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $pembimbing,
        ]);
    }

    public function update(Request $request, $id)
    {
        $pembimbing = Pembimbing::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:20',
            'email' => 'required|email|unique:pembimbing,email,' . $id,
            'keahlian' => 'nullable|string',
        ]);

        $pembimbing->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pembimbing berhasil diperbarui',
            'data' => $pembimbing,
        ]);
    }

    public function destroy($id)
    {
        $pembimbing = Pembimbing::findOrFail($id);
        $pembimbing->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pembimbing berhasil dihapus',
        ]);
    }
}