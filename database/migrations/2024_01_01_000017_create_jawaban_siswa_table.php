<?php
// 2024_01_01_000017_create_jawaban_siswa_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jawaban_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('soal_id')->constrained('soal')->onDelete('cascade');
            $table->foreignId('paket_id')->constrained('paket_soal')->onDelete('cascade');
            $table->char('jawaban', 1)->nullable(); // A, B, C, D, E atau null
            $table->boolean('is_correct')->default(false);
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();
            
            $table->unique(['siswa_id', 'soal_id', 'paket_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('jawaban_siswa');
    }
};