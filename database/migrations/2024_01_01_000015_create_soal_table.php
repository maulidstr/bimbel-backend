<?php
// 2024_01_01_000015_create_soal_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_id')->constrained('paket_soal')->onDelete('cascade');
            $table->text('deskripsi');
            $table->integer('poin')->default(1);
            $table->integer('waktu_menit')->default(1); // Waktu per soal
            $table->text('pembahasan')->nullable();
            $table->integer('nomor_urut');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('soal');
    }
};