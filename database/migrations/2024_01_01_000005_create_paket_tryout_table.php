<?php
// 2024_01_01_000005_create_paket_tryout_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('paket_tryout', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('jenis_program_id')->constrained('program_bimbel')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('paket_tryout');
    }
};