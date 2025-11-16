<?php
// app/Http/Middleware/CBTSessionMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\HasilTryout;
use App\Models\Siswa;

class CBTSessionMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $siswa = Siswa::where('user_id', $user->id)->first();
        
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan',
            ], 404);
        }

        $paketId = $request->route('paketId') ?? $request->input('paket_id');

        if (!$paketId) {
            return response()->json([
                'success' => false,
                'message' => 'Paket ID tidak ditemukan',
            ], 400);
        }

        // Cek apakah ada sesi aktif untuk paket lain
        $otherActiveSession = HasilTryout::where('siswa_id', $siswa->id)
            ->where('paket_id', '!=', $paketId)
            ->where('is_selesai', false)
            ->exists();

        if ($otherActiveSession) {
            return response()->json([
                'success' => false,
                'message' => 'Anda masih memiliki sesi tryout aktif di paket lain. Selesaikan terlebih dahulu.',
            ], 403);
        }

        return $next($request);
    }
}