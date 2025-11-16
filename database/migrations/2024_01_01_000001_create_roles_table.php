<?php
// 2024_01_01_000001_create_roles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Seed roles
        DB::table('roles')->insert([
            ['name' => 'admin_manajemen', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'admin_pembuat_soal', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'siswa', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('roles');
    }
};