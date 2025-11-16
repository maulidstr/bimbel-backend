<?php
// app/Services/CBTService.php

namespace App\Services;

use App\Models\HasilTryout;
use App\Models\JawabanSiswa;
use App\Models\Siswa;
use App\Models\PaketSoal;

class CBTService
{
    /**
     * Check apakah siswa sudah memiliki sesi aktif
     */
    public function hasActiveSession($siswaId, $paketId)
    {
        return HasilTryout::where('siswa_id', $siswaId)
            ->where('paket_id', $paketId)
            ->where('is_selesai', false)
            ->exists();
    }

    /**
     * Buat sesi tryout baru
     */
    public function createSession($siswaId, $paketId)
    {
        return HasilTryout::create([
            'siswa_id' => $siswaId,
            'paket_id' => $paketId,
            'waktu_mulai' => now(),
            'is_selesai' => false,
        ]);
    }

    /**
     * Validasi apakah siswa bisa mengakses paket soal ini
     */
    public function canAccessPaket($siswaId, $paketId)
    {
        $siswa = Siswa::find($siswaId);
        
        // Cek apakah paket di-assign ke siswa
        return $siswa->paketTryout()
            ->whereHas('paketSoal', function($query) use ($paketId) {
                $query->where('paket_soal.id', $paketId);
            })
            ->exists();
    }

    /**
     * Get sesi aktif
     */
    public function getActiveSession($siswaId, $paketId)
    {
        return HasilTryout::where('siswa_id', $siswaId)
            ->where('paket_id', $paketId)
            ->where('is_selesai', false)
            ->first();
    }

    /**
     * Finish sesi tryout
     */
    public function finishSession($siswaId, $paketId, $scoreData)
    {
        $hasil = HasilTryout::where('siswa_id', $siswaId)
            ->where('paket_id', $paketId)
            ->where('is_selesai', false)
            ->first();

        if ($hasil) {
            $hasil->update([
                'total_benar' => $scoreData['total_benar'],
                'total_salah' => $scoreData['total_salah'],
                'total_kosong' => $scoreData['total_kosong'],
                'skor' => $scoreData['skor'],
                'waktu_selesai' => now(),
                'is_selesai' => true,
            ]);

            // Update skor terakhir siswa
            $siswa = Siswa::find($siswaId);
            $siswa->update([
                'skor_tryout_terakhir' => $scoreData['skor'],
            ]);

            return $hasil;
        }

        return null;
    }
}