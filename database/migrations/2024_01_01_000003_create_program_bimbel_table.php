<?php
// 2024_01_01_000003_create_program_bimbel_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('program_bimbel', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program'); // UTBK, CPNS, SKD, dll
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('program_bimbel');
    }
};