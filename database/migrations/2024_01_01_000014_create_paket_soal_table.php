<?php
// 2024_01_01_000014_create_paket_soal_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('paket_soal', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->foreignId('jenis_program_id')->constrained('program_bimbel')->onDelete('cascade');
            $table->foreignId('dibuat_oleh')->constrained('users')->onDelete('cascade');
            $table->text('deskripsi')->nullable();
            $table->integer('durasi_menit')->default(90); // Total durasi tryout
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('paket_soal');
    }
};