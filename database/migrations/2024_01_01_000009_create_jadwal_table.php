<?php
// 2024_01_01_000009_create_jadwal_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->dateTime('tanggal');
            $table->enum('tipe', ['tryout', 'kelas']); // tryout atau kelas bimbel
            $table->foreignId('jenis_program_id')->constrained('program_bimbel')->onDelete('cascade');
            $table->string('link_zoom')->nullable();
            $table->string('lokasi')->nullable(); // untuk offline
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jadwal');
    }
};