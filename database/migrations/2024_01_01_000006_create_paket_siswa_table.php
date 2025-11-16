<?php
// 2024_01_01_000006_create_paket_siswa_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('paket_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_id')->constrained('paket_tryout')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamps();
            
            $table->unique(['paket_id', 'siswa_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('paket_siswa');
    }
};