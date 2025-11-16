<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth Controllers
use App\Http\Controllers\AuthController;

// Admin
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\MateriController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\PembimbingController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\FeedbackController;

// CBT Admin
use App\Http\Controllers\CBTAdmin\PaketSoalController;
use App\Http\Controllers\CBTAdmin\SoalController;
use App\Http\Controllers\CBTAdmin\PengaduanController;

// Student
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\MataPelajaranController;
use App\Http\Controllers\Student\KelasController;
use App\Http\Controllers\Student\TryoutController;
use App\Http\Controllers\Student\JadwalController as StudentJadwalController;
use App\Http\Controllers\Student\ProfilController;


/*
|--------------------------------------------------------------------------
| Public Authentication Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // AUTH
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/refresh-token', [AuthController::class, 'refreshToken']);

    // Program Bimbel (akses semua role)
    Route::get('/program-bimbel', fn() => response()->json([
        'success' => true,
        'data' => \App\Models\ProgramBimbel::all()
    ]));
});


/*
|--------------------------------------------------------------------------
| Admin Manajemen Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:admin_manajemen'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', [AdminSiswaController::class, 'dashboard']);

        // Paket Tryout & Materi
        Route::apiResource('paket', PaketController::class);
        Route::post('paket/{id}/assign-siswa', [PaketController::class, 'assignSiswa']);
        Route::delete('paket/{paket}/siswa/{siswa}', [PaketController::class, 'unassignSiswa']);
        Route::get('paket/{id}/siswa', [PaketController::class, 'getSiswaByPaket']);

        // Materi
        Route::apiResource('materi', MateriController::class);
        Route::post('materi/upload-pdf', [MateriController::class, 'uploadPdf']);
        Route::get('materi/download/{filename}', [MateriController::class, 'download']);

        // Jadwal Tryout & Kelas
        Route::apiResource('jadwal', JadwalController::class);
        Route::get('jadwal/program/{programId}', [JadwalController::class, 'getByProgram']);

        // Pembimbing
        Route::apiResource('pembimbing', PembimbingController::class);

        // Siswa
        Route::apiResource('siswa', AdminSiswaController::class);
        Route::patch('siswa/{id}/kehadiran', [AdminSiswaController::class, 'updateKehadiran']);
        Route::patch('siswa/{id}/skor', [AdminSiswaController::class, 'updateSkor']);

        // Feedback
        Route::apiResource('feedback', FeedbackController::class);
        Route::get('feedback/siswa/{siswaId}', [FeedbackController::class, 'getBySiswa']);
    });


/*
|--------------------------------------------------------------------------
| Admin Pembuat Soal (CBT Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:admin_pembuat_soal'])
    ->prefix('cbt-admin')
    ->group(function () {

        Route::get('/dashboard', [PaketSoalController::class, 'dashboard']);

        // Paket Soal
        Route::apiResource('paket-soal', PaketSoalController::class);
        Route::get('paket-soal/{id}/soal', [PaketSoalController::class, 'getSoalByPaket']);

        // Soal
        Route::apiResource('soal', SoalController::class);
        Route::post('soal/{id}/opsi', [SoalController::class, 'addOpsi']);
        Route::put('soal/{soalId}/opsi/{opsiId}', [SoalController::class, 'updateOpsi']);
        Route::delete('soal/{soalId}/opsi/{opsiId}', [SoalController::class, 'deleteOpsi']);

        // Pengaduan
        Route::get('pengaduan', [PengaduanController::class, 'index']);
        Route::get('pengaduan/{id}', [PengaduanController::class, 'show']);
        Route::post('pengaduan/{id}/tanggapan', [PengaduanController::class, 'tanggapi']);
    });


/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:siswa'])
    ->prefix('student')
    ->group(function () {

        Route::get('/dashboard', [StudentDashboardController::class, 'index']);

        // Mata pelajaran
        Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index']);
        Route::get('/mata-pelajaran/{paketId}', [MataPelajaranController::class, 'show']);
        Route::get('/mata-pelajaran/{paketId}/materi', [MataPelajaranController::class, 'getMateri']);

        // Kelas live
        Route::get('/kelas-live', [KelasController::class, 'index']);

        // Tryout
        Route::get('/tryout', [TryoutController::class, 'index']);
        Route::post('/tryout/{paketId}/mulai', [TryoutController::class, 'mulaiTryout']);
        Route::get('/tryout/{paketId}/soal', [TryoutController::class, 'getSoal']);
        Route::post('/tryout/simpan-jawaban', [TryoutController::class, 'simpanJawaban']);
        Route::post('/tryout/{paketId}/selesai', [TryoutController::class, 'selesaiTryout']);
        Route::get('/tryout/{paketId}/review', [TryoutController::class, 'review']);
        Route::get('/tryout/{paketId}/hasil', [TryoutController::class, 'getHasil']);

        // Jadwal
        Route::get('/jadwal', [StudentJadwalController::class, 'index']);

        // Progres
        Route::get('/progres', [StudentDashboardController::class, 'progres']);
        Route::get('/feedback', [StudentDashboardController::class, 'getFeedback']);

        // Profil
        Route::get('/profil', [ProfilController::class, 'show']);
        Route::put('/profil', [ProfilController::class, 'update']);

        // Pengaduan soal
        Route::post('/pengaduan-soal', [TryoutController::class, 'laporkanSoal']);
    });


/*
|--------------------------------------------------------------------------
| Public File Download
|--------------------------------------------------------------------------
*/
Route::get('/materi/download/{filename}', function ($filename) {
    $path = storage_path('app/public/materi/pdf/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->download($path);
})->name('materi.download');


/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint tidak ditemukan'
    ], 404);
});
