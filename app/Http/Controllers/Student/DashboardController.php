<?php
// app/Http/Controllers/Student/DashboardController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\PaketTryout;
use App\Models\PaketSoal;
use App\Models\Jadwal;
use App\Models\Materi;
use App\Models\HasilTryout;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->with('program')->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan',
            ], 404);
        }

        // Total materi yang di-assign
        $totalMateri = PaketTryout::whereHas('siswa', function($query) use ($siswa) {
            $query->where('siswa.id', $siswa->id);
        })->withCount('materi')->get()->sum('materi_count');

        // Total tryout yang di-assign
        $totalTryout = PaketSoal::whereHas('paketTryout.siswa', function($query) use ($siswa) {
            $query->where('siswa.id', $siswa->id);
        })->count();

        // Jadwal terdekat (7 hari ke depan)
        $jadwalTerdekat = Jadwal::where('jenis_program_id', $siswa->program_id)
            ->where('tanggal', '>=', now())
            ->where('tanggal', '<=', now()->addDays(7))
            ->orderBy('tanggal')
            ->limit(5)
            ->get();

        // Materi terbaru
        $materiTerbaru = Materi::whereHas('paket.siswa', function($query) use ($siswa) {
            $query->where('siswa.id', $siswa->id);
        })->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'nama' => $user->name,
                'program' => $siswa->program->nama_program,
                'totalMateri' => $totalMateri,
                'totalTryout' => $totalTryout,
                'skorTerakhir' => $siswa->skor_tryout_terakhir ?? 0,
                'kehadiran' => $siswa->total_kehadiran,
                'jadwalTerdekat' => $jadwalTerdekat,
                'materiTerbaru' => $materiTerbaru,
            ],
        ]);
    }

    public function progres(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan',
            ], 404);
        }

        // Riwayat tryout
        $riwayatTryout = HasilTryout::with('paket')
            ->where('siswa_id', $siswa->id)
            ->where('is_selesai', true)
            ->orderBy('waktu_selesai', 'desc')
            ->get();

        // Statistik
        $totalTryout = $riwayatTryout->count();
        $rataRataSkor = $riwayatTryout->avg('skor') ?? 0;
        $skorTertinggi = $riwayatTryout->max('skor') ?? 0;
        $skorTerendah = $riwayatTryout->min('skor') ?? 0;

        // Feedback
        $feedback = Feedback::with('admin')
            ->where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'siswa' => $siswa,
                'riwayatTryout' => $riwayatTryout,
                'statistik' => [
                    'totalTryout' => $totalTryout,
                    'rataRataSkor' => round($rataRataSkor, 1),
                    'skorTertinggi' => $skorTertinggi,
                    'skorTerendah' => $skorTerendah,
                ],
                'feedback' => $feedback,
            ],
        ]);
    }

    public function getFeedback(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        $feedback = Feedback::with('admin')
            ->where('siswa_id', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $feedback,
        ]);
    }
}