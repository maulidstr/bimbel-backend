<?php
// app/Http/Controllers/Student/ProfilController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)
            ->with(['user', 'program'])
            ->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $siswa,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->with('user')->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Update user
            $siswa->user->update([
                'name' => $request->name,
            ]);

            // Update siswa
            $siswa->update([
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui',
                'data' => $siswa->load(['user', 'program']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui profil: ' . $e->getMessage(),
            ], 500);
        }
    }
}