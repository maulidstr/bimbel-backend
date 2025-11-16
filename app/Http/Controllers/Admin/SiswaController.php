<?php
// app/Http/Controllers/Admin/SiswaController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $totalSiswa = Siswa::count();
        $totalPaket = \App\Models\PaketTryout::count();
        $totalJadwal = \App\Models\Jadwal::count();
        $totalPembimbing = \App\Models\Pembimbing::count();

        return response()->json([
            'success' => true,
            'data' => [
                'totalSiswa' => $totalSiswa,
                'totalPaket' => $totalPaket,
                'totalJadwal' => $totalJadwal,
                'totalPembimbing' => $totalPembimbing,
                'recentActivities' => [], // Bisa diisi dengan log aktivitas
            ],
        ]);
    }

    public function index()
    {
        $siswa = Siswa::with(['user', 'program'])->get();

        return response()->json([
            'success' => true,
            'data' => $siswa,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'program_id' => 'required|exists:program_bimbel,id',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Ambil role siswa
            $siswaRole = Role::where('name', 'siswa')->first();

            // Buat user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $siswaRole->id,
            ]);

            // Buat siswa
            $siswa = Siswa::create([
                'user_id' => $user->id,
                'program_id' => $request->program_id,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'total_kehadiran' => 0,
                'skor_tryout_terakhir' => null,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Siswa berhasil ditambahkan',
                'data' => $siswa->load(['user', 'program']),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan siswa: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $siswa = Siswa::with(['user', 'program', 'paketTryout', 'kelas'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $siswa,
        ]);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $siswa->user_id,
            'program_id' => 'required|exists:program_bimbel,id',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Update user
            $siswa->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Update siswa
            $siswa->update([
                'program_id' => $request->program_id,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Siswa berhasil diperbarui',
                'data' => $siswa->load(['user', 'program']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui siswa: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        
        DB::beginTransaction();
        try {
            $user = $siswa->user;
            $siswa->delete();
            $user->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Siswa berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus siswa: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updateKehadiran(Request $request, $id)
    {
        $request->validate([
            'total_kehadiran' => 'required|integer|min:0',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update(['total_kehadiran' => $request->total_kehadiran]);

        return response()->json([
            'success' => true,
            'message' => 'Kehadiran berhasil diperbarui',
            'data' => $siswa,
        ]);
    }

    public function updateSkor(Request $request, $id)
    {
        $request->validate([
            'skor_tryout_terakhir' => 'required|numeric|min:0',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update(['skor_tryout_terakhir' => $request->skor_tryout_terakhir]);

        return response()->json([
            'success' => true,
            'message' => 'Skor berhasil diperbarui',
            'data' => $siswa,
        ]);
    }
}