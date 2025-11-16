<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PaketSoal;
use App\Models\Soal;
use App\Models\JawabanSiswa;
use App\Models\HasilTryout;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TryoutController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        // Ambil paket soal yang di-assign ke siswa
        $paketSoal = PaketSoal::whereHas('paketTryout.siswa', function($query) use ($siswa) {
            $query->where('siswa.id', $siswa->id);
        })->with(['jenisProgram', 'soal'])->get();
        
        // Cek status pengerjaan
        $paketSoal->map(function($paket) use ($siswa) {
            $hasil = HasilTryout::where('siswa_id', $siswa->id)
                ->where('paket_id', $paket->id)
                ->first();
            
            $paket->status = $hasil ? ($hasil->is_selesai ? 'selesai' : 'sedang_dikerjakan') : 'belum_dikerjakan';
            $paket->hasil = $hasil;
            return $paket;
        });
        
        return response()->json([
            'success' => true,
            'data' => $paketSoal,
        ]);
    }

    public function mulaiTryout(Request $request, $paketId)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        // Cek apakah ada sesi aktif
        $hasilAktif = HasilTryout::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->where('is_selesai', false)
            ->first();
        
        if ($hasilAktif) {
            return response()->json([
                'success' => true,
                'message' => 'Melanjutkan sesi tryout',
                'data' => [
                    'hasil_id' => $hasilAktif->id,
                    'waktu_mulai' => $hasilAktif->waktu_mulai,
                ],
            ]);
        }
        
        // Cek apakah sudah pernah selesai
        $sudahSelesai = HasilTryout::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->where('is_selesai', true)
            ->exists();
        
        if ($sudahSelesai) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah mengerjakan tryout ini',
            ], 400);
        }
        
        // Buat sesi baru
        $hasil = HasilTryout::create([
            'siswa_id' => $siswa->id,
            'paket_id' => $paketId,
            'waktu_mulai' => now(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Tryout dimulai',
            'data' => [
                'hasil_id' => $hasil->id,
                'waktu_mulai' => $hasil->waktu_mulai,
            ],
        ]);
    }

    public function getSoal(Request $request, $paketId)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        // Ambil soal dengan opsi jawaban
        $soal = Soal::where('paket_id', $paketId)
            ->with(['opsiJawaban'])
            ->orderBy('nomor_urut')
            ->get();
        
        // Ambil jawaban yang sudah disimpan
        $jawaban = JawabanSiswa::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->get()
            ->keyBy('soal_id');
        
        // Mapping soal dengan jawaban
        $soal = $soal->map(function($item) use ($jawaban) {
            $item->jawaban_siswa = $jawaban->get($item->id)->jawaban ?? null;
            return $item;
        });
        
        return response()->json([
            'success' => true,
            'data' => $soal,
        ]);
    }

    public function simpanJawaban(Request $request)
    {
        $request->validate([
            'soal_id' => 'required|exists:soal,id',
            'paket_id' => 'required|exists:paket_soal,id',
            'jawaban' => 'required|in:A,B,C,D,E',
        ]);
        
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        // Cek apakah jawaban benar
        $soal = Soal::with('opsiJawaban')->find($request->soal_id);
        $jawabanBenar = $soal->opsiJawaban->where('is_correct', true)->first();
        $isCorrect = $jawabanBenar && $jawabanBenar->opsi === $request->jawaban;
        
        // Simpan atau update jawaban
        JawabanSiswa::updateOrCreate(
            [
                'siswa_id' => $siswa->id,
                'soal_id' => $request->soal_id,
                'paket_id' => $request->paket_id,
            ],
            [
                'jawaban' => $request->jawaban,
                'is_correct' => $isCorrect,
                'answered_at' => now(),
            ]
        );
        
        return response()->json([
            'success' => true,
            'message' => 'Jawaban tersimpan',
        ]);
    }

    public function selesaiTryout(Request $request, $paketId)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        // Hitung hasil
        $totalBenar = JawabanSiswa::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->where('is_correct', true)
            ->count();
        
        $totalSalah = JawabanSiswa::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->where('is_correct', false)
            ->whereNotNull('jawaban')
            ->count();
        
        $totalSoal = Soal::where('paket_id', $paketId)->count();
        $totalKosong = $totalSoal - ($totalBenar + $totalSalah);
        
        // Hitung skor (contoh: benar +4, salah -1, kosong 0)
        $skor = ($totalBenar * 4) - ($totalSalah * 1);
        
        // Update hasil tryout
        $hasil = HasilTryout::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->first();
        
        $hasil->update([
            'total_benar' => $totalBenar,
            'total_salah' => $totalSalah,
            'total_kosong' => $totalKosong,
            'skor' => $skor,
            'waktu_selesai' => now(),
            'is_selesai' => true,
        ]);
        
        // Update skor terakhir siswa
        $siswa->update([
            'skor_tryout_terakhir' => $skor,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Tryout selesai',
            'data' => [
                'total_benar' => $totalBenar,
                'total_salah' => $totalSalah,
                'total_kosong' => $totalKosong,
                'skor' => $skor,
            ],
        ]);
    }

    public function review(Request $request, $paketId)
    {
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        // Cek apakah sudah selesai
        $hasil = HasilTryout::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->where('is_selesai', true)
            ->first();
        
        if (!$hasil) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum menyelesaikan tryout ini',
            ], 400);
        }
        
        // Ambil soal dengan jawaban siswa dan pembahasan
        $soal = Soal::where('paket_id', $paketId)
            ->with(['opsiJawaban'])
            ->orderBy('nomor_urut')
            ->get();
        
        $jawaban = JawabanSiswa::where('siswa_id', $siswa->id)
            ->where('paket_id', $paketId)
            ->get()
            ->keyBy('soal_id');
        
        $soal = $soal->map(function($item) use ($jawaban) {
            $jawabanSiswa = $jawaban->get($item->id);
            $item->jawaban_siswa = $jawabanSiswa ? $jawabanSiswa->jawaban : null;
            $item->is_correct = $jawabanSiswa ? $jawabanSiswa->is_correct : false;
            $item->jawaban_benar = $item->opsiJawaban->where('is_correct', true)->first()->opsi ?? null;
            return $item;
        });
        
        return response()->json([
            'success' => true,
            'data' => [
                'soal' => $soal,
                'hasil' => $hasil,
            ],
        ]);
    }

    public function laporkanSoal(Request $request)
    {
        $request->validate([
            'soal_id' => 'required|exists:soal,id',
            'isi_laporan' => 'required|string',
        ]);
        
        $user = $request->user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        DB::table('pengaduan_soal')->insert([
            'siswa_id' => $siswa->id,
            'soal_id' => $request->soal_id,
            'isi_laporan' => $request->isi_laporan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim',
        ]);
    }
}