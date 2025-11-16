<?php
// 2024_01_01_000007_create_materi_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['video', 'pdf']); // video = link YouTube, pdf = upload file
            $table->string('link'); // URL untuk video atau path file PDF
            $table->foreignId('paket_id')->constrained('paket_tryout')->onDelete('cascade');
            $table->integer('urutan')->default(1);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('materi');
    }
};