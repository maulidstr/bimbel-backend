<?php
// app/Services/ScoreCalculationService.php

namespace App\Services;

use App\Models\JawabanSiswa;
use App\Models\Soal;

class ScoreCalculationService
{
    /**
     * Hitung skor tryout
     * Default: Benar +4, Salah -1, Kosong 0
     */
    public function calculateScore($siswaId, $paketId, $poinBenar = 4, $poinSalah = -1)
    {
        $totalBenar = JawabanSiswa::where('siswa_id', $siswaId)
            ->where('paket_id', $paketId)
            ->where('is_correct', true)
            ->count();

        $totalSalah = JawabanSiswa::where('siswa_id', $siswaId)
            ->where('paket_id', $paketId)
            ->where('is_correct', false)
            ->whereNotNull('jawaban')
            ->count();

        $totalSoal = Soal::where('paket_id', $paketId)->count();
        $totalKosong = $totalSoal - ($totalBenar + $totalSalah);

        $skor = ($totalBenar * $poinBenar) + ($totalSalah * $poinSalah);

        return [
            'total_benar' => $totalBenar,
            'total_salah' => $totalSalah,
            'total_kosong' => $totalKosong,
            'skor' => max(0, $skor), // Skor minimal 0
        ];
    }

    /**
     * Hitung persentase ketepatan
     */
    public function calculateAccuracy($siswaId, $paketId)
    {
        $totalDijawab = JawabanSiswa::where('siswa_id', $siswaId)
            ->where('paket_id', $paketId)
            ->whereNotNull('jawaban')
            ->count();

        if ($totalDijawab === 0) {
            return 0;
        }

        $totalBenar = JawabanSiswa::where('siswa_id', $siswaId)
            ->where('paket_id', $paketId)
            ->where('is_correct', true)
            ->count();

        return round(($totalBenar / $totalDijawab) * 100, 2);
    }
}