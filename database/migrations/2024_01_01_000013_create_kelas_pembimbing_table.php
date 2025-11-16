<?php
// 2024_01_01_000013_create_kelas_pembimbing_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kelas_pembimbing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('pembimbing_id')->constrained('pembimbing')->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['kelas_id', 'pembimbing_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('kelas_pembimbing');
    }
};